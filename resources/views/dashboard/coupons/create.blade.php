<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">{{ __('dashboard.brand_create') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                @include('layouts.dashboard.includes.validation-error')

                <form id="coupon-form">

                    @csrf

                    <div class="form-group">
                        <label>Coupon Code</label>
                        <input type="text" name="code" value="{{ old('code') }}" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Discount %</label>
                        <input type="number" name="discount_percentage" value="{{ old('discount_percentage') }}" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Start Date</label>
                        <input type="date" name="start_date" value="{{ old('start_date') }}" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>End Date</label>
                        <input type="date" name="end_date" value="{{ old('end_date') }}" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Limit</label>
                        <input type="number" name="limit" value="{{ old('limit') }}" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Status</label>

                        <div class="input-group">
                            <div class="d-inline-block custom-control custom-radio mr-1">
                                <input type="radio" value="1" name="is_active" class="custom-control-input"
                                    id="active">
                                <label class="custom-control-label" for="active">
                                    Active
                                </label>
                            </div>

                            <div class="d-inline-block custom-control custom-radio">
                                <input type="radio" value="0" name="is_active" class="custom-control-input"
                                    id="inactive">
                                <label class="custom-control-label" for="inactive">
                                    Inactive
                                </label>
                            </div>
                        </div>
                    </div>

                    <div id="coupon-errors"></div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            Close
                        </button>

                        <button type="submit" class="btn btn-primary">
                            Save
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>
