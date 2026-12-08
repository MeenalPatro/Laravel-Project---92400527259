<?php

namespace App\Http\Requests;

use App\Models\DnsRecord;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class DnsRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $priority = $this->input('priority');

        $this->merge([
            'type' => strtoupper(trim((string) $this->input('type'))),
            'name' => trim((string) $this->input('name')),
            'content' => trim((string) $this->input('content')),
            'priority' => ($priority === '' || $priority === null) ? null : $priority,
        ]);
    }

    public function rules(): array
    {
        $isMx = $this->input('type') === 'MX';

        return [
            'domain_id' => ['required', 'integer', 'exists:domain_records,id'],
            'type' => ['required', 'string', Rule::in(DnsRecord::TYPES)],
            'name' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string', 'max:2000'],
            'ttl' => ['required', 'integer', 'min:60', 'max:86400'],
            'priority' => $isMx
                ? ['required', 'integer', 'min:0', 'max:65535']
                : ['nullable', 'integer', 'min:0', 'max:65535'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->hasAny(['type', 'name', 'content'])) {
                return;
            }

            $name = (string) $this->input('name');
            if (!$this->isValidHostName($name)) {
                $validator->errors()->add('name', 'Enter @, *, or a valid host/subdomain name without spaces or protocols.');
            }

            $type = (string) $this->input('type');
            $content = (string) $this->input('content');

            match ($type) {
                'A' => filter_var($content, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) === false
                    && $validator->errors()->add('content', 'Enter a valid IPv4 address for an A record (e.g. 93.184.216.34).'),
                'AAAA' => filter_var($content, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6) === false
                    && $validator->errors()->add('content', 'Enter a valid IPv6 address for an AAAA record (e.g. 2001:db8::1).'),
                'CNAME' => !$this->isValidTargetDomain($content)
                    && $validator->errors()->add('content', 'Enter a valid target domain name for a CNAME record (e.g. target.example.com).'),
                'MX' => !$this->isValidTargetDomain($content)
                    && $validator->errors()->add('content', 'Enter a valid mail server hostname for an MX record (e.g. mail.example.com).'),
                'NS' => !$this->isValidTargetDomain($content)
                    && $validator->errors()->add('content', 'Enter a valid nameserver hostname for an NS record (e.g. ns1.example.com).'),
                default => null,
            };
        });
    }

    public function validatedPayload(): array
    {
        $data = $this->validated();

        if ($data['type'] !== 'MX') {
            $data['priority'] = null;
        }

        return $data;
    }

    private function isValidHostName(string $name): bool
    {
        if ($name === '@' || $name === '*') {
            return true;
        }

        if (preg_match('/^\*(?:\.[A-Za-z0-9_](?:[A-Za-z0-9_-]{0,61}[A-Za-z0-9_])?)*\.?$/', $name) === 1) {
            return strlen($name) <= 253;
        }

        return preg_match(
            '/^(?=.{1,253}\.?$)[A-Za-z0-9_](?:[A-Za-z0-9_-]{0,61}[A-Za-z0-9_])?(?:\.[A-Za-z0-9_](?:[A-Za-z0-9_-]{0,61}[A-Za-z0-9_])?)*\.?$/',
            $name
        ) === 1;
    }

    private function isValidTargetDomain(string $value): bool
    {
        if (filter_var($value, FILTER_VALIDATE_IP) !== false) {
            return false;
        }

        return preg_match(
            '/^(?=.{1,253}\.?$)(?:[A-Za-z0-9](?:[A-Za-z0-9-]{0,61}[A-Za-z0-9])?\.)+[A-Za-z]{2,63}\.?$/',
            $value
        ) === 1;
    }

    public function messages(): array
    {
        return [
            'domain_id.required' => 'Please select a domain.',
            'domain_id.exists' => 'The selected domain could not be found.',
            'priority.required' => 'Priority is required for MX records.',
            'ttl.min' => 'TTL must be at least 60 seconds.',
            'ttl.max' => 'TTL may not exceed 86400 seconds.',
        ];
    }
}
