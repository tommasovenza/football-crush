<?php

namespace App\Http\Requests;

use App\Enums\EntryType;
use App\Models\Entry;
use App\Models\Tournament;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreEntryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['name' => trim((string) $this->input('name'))]);
    }

    public function rules(): array
    {
        return [
            'tournament_id' => [
                'required', 'integer',
                Rule::exists('tournaments', 'id')->where(fn ($q) => $q->whereIn(
                    'id', Tournament::acceptingEntries()->select('id')
                )),
            ],
            'name' => [
                'required', 'string', 'max:40',
                Rule::unique('entries', 'name')->where('tournament_id', $this->integer('tournament_id')),
            ],
            'type' => ['required', Rule::enum(EntryType::class)],
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator) {
            $count = Entry::where('user_id', $this->user()->id)
                ->where('tournament_id', $this->integer('tournament_id'))
                ->count();

            if ($count >= Entry::MAX_PER_USER) {
                $validator->errors()->add('tournament_id', 'Hai già '.Entry::MAX_PER_USER.' pronostici per questo torneo.');
            }
        }];
    }

    public function messages(): array
    {
        return [
            'tournament_id.required' => 'Scegli un torneo.',
            'tournament_id.exists' => 'Per questo torneo i pronostici sono chiusi.',
            'name.required' => 'Scegli un nickname.',
            'name.max' => 'Il nickname può avere al massimo 40 caratteri.',
            'name.unique' => 'Questo nickname è già usato in questo torneo.',
            'type.required' => 'Scegli se giocare per vincere o per perdere.',
            'type.enum' => 'Scegli se giocare per vincere o per perdere.',
        ];
    }
}
