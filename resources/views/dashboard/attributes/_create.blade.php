<div class="modal fade" id="createAttributeModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5>{{ __('dashboard.create_attribute') }}</h5>
                <button class="close" data-dismiss="modal"> &times; </button>
            </div>
            <div class="modal-body">
                <div id="create-attribute-errors"></div>
                <form id="create-attribute-form">
                    @csrf
                    <div class="form-group">
                        <label>{{ __('dashboard.attribute_name_en') }}</label>
                        <input class="form-control" name="name[en]">
                    </div>
                    <div class="form-group">
                        <label>{{ __('dashboard.attribute_name_ar') }}</label>
                        <input class="form-control" name="name[ar]">
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <h5>{{ __('dashboard.attribute_values') }}</h5>
                        <button type="button" id="add-value" class="btn btn-success btn-sm">
                            <i class="la la-plus"></i>
                            {{ __('dashboard.add_attribute_value') }}
                        </button>
                    </div>
                    <div id="values-wrapper">
                        <div class="row value-item">
                            <div class="col-md-5">
                                <input class="form-control" name="values[0][en]" placeholder="Value EN">
                            </div>
                            <div class="col-md-5">
                                <input class="form-control" name="values[0][ar]" placeholder="Value AR">
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-danger remove-value">
                                    <i class="la la-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-dismiss="modal"> Close </button>
                        <button class="btn btn-success"> Save </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
