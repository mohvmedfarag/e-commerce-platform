<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\FaqRequest;
use App\Models\Faq;
use App\Services\Dashboard\FaqService;

class FaqController extends Controller
{
    public function __construct(
        private FaqService $faqService,
    )
    {
        $this->middleware('can:faqs');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $keyword = request('keyword');

        $faqs = $this->faqService->faqs($keyword);

        return view('dashboard.faq.index', compact('faqs', 'keyword'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    public function store(FaqRequest $request)
    {
        try {

            $faq = $this->faqService->create(
                $request->validated()
            );

            return response()->json([
                'status'  => true,
                'message' => __('dashboard.success_msg'),
                'faq'     => $faq,
            ], 201);

        } catch (\Exception $e) {

            return response()->json([
                'status'  => false,
                'message' => __('dashboard.error_msg'),
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    public function edit(Faq $faq)
    {
        return view('dashboard.faq._update', compact('faq'));
    }

    public function update(FaqRequest $request, Faq $faq)
    {
        try {

            $this->faqService->update(
                $faq,
                $request->validated()
            );

            return back()->with(
                'success',
                __('dashboard.success_msg')
            );

        } catch (\Exception $e) {

            return back()
                ->withInput()
                ->with('error', __('dashboard.error_msg'));
        }
    }

    public function destroy(Faq $faq)
    {
        try {

            $this->faqService->delete($faq);

            return response()->json([
                'status'  => true,
                'message' => __('dashboard.success_msg'),
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'status'  => false,
                'message' => __('dashboard.error_msg'),
            ], 500);
        }
    }
}
