<?php

namespace App\Moods;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MoodRequest extends FormRequest
{
    protected $redirectRoute = 'mood';

    public function rules(): array
    {
        $started = Rule::requiredIf($this->hasAny(['feeling', 'company', 'time']));

        return [
            'feeling' => [$started, Rule::enum(Feeling::class)],
            'company' => [$started, Rule::enum(Company::class)],
            'time' => [$started, Rule::enum(Time::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'feeling.*' => 'Choose what kind of film or show you want.',
            'company.*' => 'Choose who is watching.',
            'time.*' => 'Choose how long you have.',
        ];
    }

    public function answers(): ?MoodAnswers
    {
        if (! $this->has('feeling')) {
            return null;
        }

        return new MoodAnswers(
            $this->enum('feeling', Feeling::class),
            $this->enum('company', Company::class),
            $this->enum('time', Time::class),
        );
    }
}
