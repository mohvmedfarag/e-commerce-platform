<?php

namespace App\Repositories\Dashboard;

use App\Models\Faq;

class FaqRepository
{
    /**
     * Display all FAQs.
     */
    public function faqs($keyword = null)
    {
        return Faq::when($keyword, function ($query) use ($keyword) {

                $query->where('question->en', 'like', "%{$keyword}%")
                      ->orWhere('question->ar', 'like', "%{$keyword}%")
                      ->orWhere('answer->en', 'like', "%{$keyword}%")
                      ->orWhere('answer->ar', 'like', "%{$keyword}%");

            })
            ->latest()
            ->paginate(10);
    }

    /**
     * Store new FAQ.
     */
    public function create(array $data): Faq
    {
        return Faq::create($data);
    }

    /**
     * Update FAQ.
     */
    public function update(Faq $faq, array $data): Faq
    {
        $faq->update($data);

        return $faq->fresh();
    }

    /**
     * Delete FAQ.
     */
    public function delete(Faq $faq): bool
    {
        return $faq->delete();
    }
}
