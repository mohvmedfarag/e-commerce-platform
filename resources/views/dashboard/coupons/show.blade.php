<div class="modal fade" id="couponDetailsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Coupon Details</h5>

                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <div class="modal-body">

                <table class="table table-bordered">

                    <tr>
                        <th>Code</th>
                        <td id="coupon-code"></td>
                    </tr>

                    <tr>
                        <th>Discount</th>
                        <td id="coupon-discount"></td>
                    </tr>

                    <tr>
                        <th>Start Date</th>
                        <td id="coupon-start"></td>
                    </tr>

                    <tr>
                        <th>End Date</th>
                        <td id="coupon-end"></td>
                    </tr>

                    <tr>
                        <th>Limit</th>
                        <td id="coupon-limit"></td>
                    </tr>

                    <tr>
                        <th>Used</th>
                        <td id="coupon-used"></td>
                    </tr>

                    <tr>
                        <th>Remaining</th>
                        <td id="coupon-remaining"></td>
                    </tr>

                    <tr>
                        <th>Status</th>
                        <td id="coupon-status"></td>
                    </tr>

                    <tr>
                        <th>{{ __('dashboard.created_at') }}</th>
                        <td id="coupon-created_at"></td>
                    </tr>

                </table>

            </div>

        </div>
    </div>
</div>
