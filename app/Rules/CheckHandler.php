<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class CheckHandler implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!preg_match('/^@[a-zA-Z0-9_-]+$/', $value)) {
            $fail('O link precisa começar com o @ e vc só pode usar _ - letras e números. Ah, não use espaços!');
        }
        
        
        // if (!str_starts_with($value, '@')){
        //     $fail('O link precisa começar com o @!');
        // }

        // if(str_contains($value, ' ')){
        //     $fail('O link não pode ter espaços!');
        // }
    }
}
