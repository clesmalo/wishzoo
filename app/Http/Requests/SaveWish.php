<?php

namespace App\Http\Requests;

use App\Models\Wish;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

class SaveWish extends FormRequest
{
    public function authorize(): bool
    {
        $wish = $this->route('wish');

        return $wish === null || $wish->user_id === $this->user()->id;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'product_url' => ['nullable', 'url:http,https', 'max:2048'],
            'price' => ['nullable', 'regex:/^\d{1,7}(?:\.\d{1,2})?$/'],
            'priority' => ['required', Rule::in(Wish::PRIORITIES)],
            'occasion' => ['required', Rule::in(Wish::OCCASIONS)],
            'image' => ['nullable', File::types(['jpg', 'jpeg', 'png', 'webp'])->max('5mb')],
            'remove_image' => ['sometimes', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return ['name' => 'nombre', 'description' => 'detalles', 'product_url' => 'enlace',
            'price' => 'precio', 'priority' => 'prioridad', 'occasion' => 'ocasión', 'image' => 'foto'];
    }

    public function wishFields(): array
    {
        $fields = $this->safe()->only(['name', 'description', 'product_url', 'priority', 'occasion']);
        $price = $this->validated('price');
        $cents = null;

        if ($price !== null) {
            [$pesos, $fraction] = array_pad(explode('.', (string) $price, 2), 2, '');
            $cents = (int) $pesos * 100 + (int) str_pad($fraction, 2, '0');
        }

        return $fields + ['price_cents' => $cents];
    }
}
