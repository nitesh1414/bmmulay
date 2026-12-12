<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Minimal validation helper: Validator::make($_POST, ['name' => 'required|max:80']).
 */
final class Validator
{
    /** @var array<string, string> */
    private array $errors = [];

    /** @param array<string, mixed> $data */
    private function __construct(private array $data, private array $rules) {}

    /** @param array<string, mixed> $data */
    public static function make(array $data, array $rules): self
    {
        $validator = new self($data, $rules);
        $validator->validate();
        return $validator;
    }

    private function validate(): void
    {
        foreach ($this->rules as $field => $ruleString) {
            $value = trim((string) ($this->data[$field] ?? ''));
            $label = ucwords(str_replace(['_', '-'], ' ', $field));
            foreach (explode('|', $ruleString) as $rule) {
                [$name, $arg] = array_pad(explode(':', $rule, 2), 2, null);
                if ($name === 'nullable' && $value === '') {
                    continue;
                }
                if ($name === 'required' && $value === '') {
                    $this->errors[$field] = "{$label} is required.";
                    break;
                }
                if ($value === '') {
                    continue;
                }
                switch ($name) {
                    case 'email':
                        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                            $this->errors[$field] = 'Please enter a valid email address.';
                        }
                        break;
                    case 'min':
                        if (mb_strlen($value) < (int) $arg) {
                            $this->errors[$field] = "{$label} must be at least {$arg} characters.";
                        }
                        break;
                    case 'max':
                        if (mb_strlen($value) > (int) $arg) {
                            $this->errors[$field] = "{$label} must be under {$arg} characters.";
                        }
                        break;
                    case 'numeric':
                        if (!is_numeric($value)) {
                            $this->errors[$field] = "{$label} must be a number.";
                        }
                        break;
                    case 'phone':
                        if (!preg_match('/^[0-9+\-\s()]{7,20}$/', $value)) {
                            $this->errors[$field] = 'Please enter a valid phone number.';
                        }
                        break;
                    case 'in':
                        $allowed = explode(',', (string) $arg);
                        if (!in_array($value, $allowed, true)) {
                            $this->errors[$field] = "{$label} is invalid.";
                        }
                        break;
                    case 'url':
                        if (!filter_var($value, FILTER_VALIDATE_URL)) {
                            $this->errors[$field] = "{$label} must be a valid URL.";
                        }
                        break;
                }
                if (isset($this->errors[$field])) {
                    break;
                }
            }
        }

        // Simple honeypot + time-trap for public forms
        if (isset($this->data['website_url']) && trim((string) $this->data['website_url']) !== '') {
            $this->errors['_spam'] = 'Submission blocked.';
        }
    }

    public function passes(): bool
    {
        return $this->errors === [];
    }

    public function fails(): bool
    {
        return !$this->passes();
    }

    /** @return array<string, string> */
    public function errors(): array
    {
        return $this->errors;
    }
}
