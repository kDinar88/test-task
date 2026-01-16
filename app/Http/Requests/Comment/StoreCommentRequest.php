<?php

namespace App\Http\Requests\Comment;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class StoreCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'content' => ['required', 'string', 'max:2000'],
            'commentable_type' => ['required', 'string', Rule::in(['news', 'video_post', 'comment'])],
            'commentable_id' => ['required', 'integer', 'exists:' . $this->getCommentableTable() . ',id'],
            'parent_id' => ['nullable', 'integer', 'exists:comments,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'commentable_id.exists' => 'The selected content does not exist.',
        ];
    }

    protected function getCommentableTable(): string
    {
        return match ($this->input('commentable_type')) {
            'news' => 'news',
            'video_post' => 'video_posts',
            'comment' => 'comments',
            default => 'news',
        };
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Validation errors',
            'errors' => $validator->errors()
        ], 422));
    }
}

