<?php

namespace App\Services\Dashboard;

use App\Models\Faq;
use App\Repositories\Dashboard\FaqRepository;

class FaqService
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        private FaqRepository $faqRepository,
    ){}

    public function faqs($keyword = null)
    {
        return $this->faqRepository->faqs($keyword);
    }

    public function create(array $data)
    {
        return $this->faqRepository->create($data);
    }

    public function update(Faq $faq, array $data)
    {
        return $this->faqRepository->update($faq, $data);
    }

    public function delete(Faq $faq)
    {
        return $this->faqRepository->delete($faq);
    }
}
