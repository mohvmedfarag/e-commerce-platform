<?php

use Livewire\Component;

new class extends Component {
    public ?string $productType = null;

    public function selectType(string $type)
    {
        if (!in_array($type, ['simple', 'variant'])) {
            return;
        }

        $this->productType = $type;
    }

    public function backToProductType()
    {
        $this->productType = null;
    }
};
?>

<div>

    @if ($productType === null)
        {{-- ============================================ --}}
        {{-- PRODUCT TYPE SELECTION --}}
        {{-- ============================================ --}}

        <div class="text-center mb-5">

            <h3 class="mb-2">
                Create Product
            </h3>

            <p class="text-muted">
                Choose how you want to create your product.
            </p>

        </div>


        <div class="row justify-content-center">

            {{-- ============================================ --}}
            {{-- SIMPLE PRODUCT --}}
            {{-- ============================================ --}}

            <div class="col-md-5 mb-4">

                <div class="card border-primary h-100">

                    <div class="card-body text-center d-flex flex-column">

                        <div class="mb-4">

                            <div class="rounded-circle bg-primary text-white
                                d-inline-flex align-items-center justify-content-center"
                                style="width:80px;height:80px;">

                                <i class="la la-cube font-large-2"></i>

                            </div>
                        </div>

                        <h4 class="card-title">Simple Product</h4>

                        <p class="text-muted">
                            Create a product with a single price
                            and stock quantity.
                        </p>

                        <div class="text-left mb-4">

                            <div class="mb-2">
                                <i class="la la-check text-success"></i>
                                One product price
                            </div>

                            <div class="mb-2">
                                <i class="la la-check text-success"></i>
                                One stock quantity
                            </div>

                            <div class="mb-2">
                                <i class="la la-check text-success"></i>
                                Optional discount
                            </div>
                        </div>

                        <div class="mt-auto">

                            <button type="button" class="btn btn-primary btn-block" wire:click="selectType('simple')"
                                wire:loading.attr="disabled">

                                <span wire:loading.remove wire:target="selectType('simple')">
                                    Create Simple Product
                                    <i class="la la-arrow-right"></i>
                                </span>

                                <span wire:loading wire:target="selectType('simple')">Loading...</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>


            {{-- ============================================ --}}
            {{-- PRODUCT WITH VARIANTS --}}
            {{-- ============================================ --}}

            <div class="col-md-5 mb-4">

                <div class="card border-info h-100">

                    <div class="card-body text-center d-flex flex-column">

                        <div class="mb-4">

                            <div class="rounded-circle bg-info text-white
                                d-inline-flex align-items-center justify-content-center"
                                style="width:80px;height:80px;">

                                <i class="la la-th-large font-large-2"></i>
                            </div>
                        </div>

                        <h4 class="card-title"> Product With Variants</h4>

                        <p class="text-muted">
                            Create a product with multiple variants,
                            each with its own price and stock.
                        </p>

                        <div class="text-left mb-4">

                            <div class="mb-2">
                                <i class="la la-check text-success"></i>
                                Multiple attributes
                            </div>

                            <div class="mb-2">
                                <i class="la la-check text-success"></i>
                                Multiple variants
                            </div>

                            <div class="mb-2">
                                <i class="la la-check text-success"></i>
                                Price per variant
                            </div>

                            <div class="mb-2">
                                <i class="la la-check text-success"></i>
                                Stock per variant
                            </div>
                        </div>

                        <div class="mt-auto">

                            <button type="button" class="btn btn-info btn-block" wire:click="selectType('variant')"
                                wire:loading.attr="disabled">

                                <span wire:loading.remove wire:target="selectType('variant')">

                                    Create Product With Variants

                                    <i class="la la-arrow-right"></i>

                                </span>

                                <span wire:loading wire:target="selectType('variant')"> Loading... </span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @elseif ($productType === 'simple')
        {{-- ============================================ --}}
        {{-- SIMPLE PRODUCT --}}
        {{-- ============================================ --}}

        <div class="mb-3">

            <button type="button" class="btn btn-outline-secondary" wire:click="backToProductType">

                <i class="la la-arrow-left"></i>
                Back
            </button>
        </div>

        <livewire:dashboard.products.create-simple-product />
    @elseif ($productType === 'variant')
        {{-- ============================================ --}}
        {{-- VARIANT PRODUCT --}}
        {{-- ============================================ --}}

        <div class="mb-3">

            <button type="button" class="btn btn-outline-secondary" wire:click="backToProductType">
                <i class="la la-arrow-left"></i>
                Back
            </button>
        </div>

        <livewire:dashboard.products.create-variant-product />
    @endif
</div>
