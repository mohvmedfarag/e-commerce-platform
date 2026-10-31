<div class="modal fade" id="updateAttributeModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5>{{ __('dashboard.update_attribute') }}</h5>
            </div>
            <div class="modal-body">
                <div id="update-attribute-errors"></div>
                <form id="update-attribute-form" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" id="attribute_id">
                    <div class="form-group">
                        <label>{{ __('dashboard.attribute_name_en') }}</label>
                        <input id="attribute_name_en" class="form-control" name="name[en]">
                    </div>
                    <div class="form-group">
                        <label>{{ __('dashboard.attribute_name_ar') }}</label>
                        <input id="attribute_name_ar" class="form-control" name="name[ar]">
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <h5>{{ __('dashboard.attribute_values') }}</h5>
                        <button type="button" id="add-update-value" class="btn btn-success btn-sm">
                            {{ __('dashboard.add_attribute_value') }}
                        </button>
                    </div>
                    <div id="update-values-wrapper">
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-dismiss="modal"> Close </button>
                        <button class="btn btn-primary"> Update </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
