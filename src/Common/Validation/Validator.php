<?php

declare(strict_types=1);

namespace SuperDash\Common\Validation;

class Validator
{
    private array $errors = [];

    public function __construct(
        private readonly array $data,
        private readonly array $rules,
    ) {}

    public static function make(array $data, array $rules): self
    {
        $v = new self($data, $rules);
        $v->validate();
        return $v;
    }

    public function fails(): bool { return !empty($this->errors); }
    public function passes(): bool { return empty($this->errors); }
    public function errors(): array { return $this->errors; }
    public function firstError(): string { return reset($this->errors) ?: ''; }

    private function validate(): void
    {
        foreach ($this->rules as $field => $ruleString) {
            $rules = explode('|', $ruleString);
            $value = $this->data[$field] ?? null;

            foreach ($rules as $rule) {
                [$ruleName, $param] = array_pad(explode(':', $rule, 2), 2, null);

                switch ($ruleName) {
                    case 'required':
                        if ($value === null || trim((string)$value) === '') {
                            $this->errors[$field] = ucfirst($field) . ' est requis.';
                        }
                        break;
                    case 'email':
                        if ($value !== null && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                            $this->errors[$field] = 'Adresse email invalide.';
                        }
                        break;
                    case 'min':
                        if ($value !== null && mb_strlen((string)$value) < (int)$param) {
                            $this->errors[$field] = ucfirst($field) . " doit contenir au moins {$param} caractères.";
                        }
                        break;
                    case 'max':
                        if ($value !== null && mb_strlen((string)$value) > (int)$param) {
                            $this->errors[$field] = ucfirst($field) . " ne peut pas dépasser {$param} caractères.";
                        }
                        break;
                    case 'confirmed':
                        $confirm = $this->data[$field . '_confirmation'] ?? null;
                        if ($value !== $confirm) {
                            $this->errors[$field] = 'Les mots de passe ne correspondent pas.';
                        }
                        break;
                    case 'in':
                        $allowed = explode(',', $param ?? '');
                        if ($value !== null && !in_array($value, $allowed, true)) {
                            $this->errors[$field] = ucfirst($field) . ' contient une valeur invalide.';
                        }
                        break;
                }

                if (isset($this->errors[$field])) {
                    break; // Stop checking this field after first failure
                }
            }
        }
    }
}
