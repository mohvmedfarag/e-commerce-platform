<!-- Update FAQ Modal -->
<div class="modal fade" id="updateFaqModal" tabindex="-1" role="dialog"
    aria-labelledby="updateFaqModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg" role="document">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="updateFaqModalLabel">
                    {{ __('dashboard.update_faq') }}
                </h5>

                <button type="button" class="close" data-dismiss="modal"
                    aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">

                <div id="update-faq-errors"></div>

                <form id="update-faq-form" method="POST">

                    @csrf
                    @method('PUT')

                    <input type="hidden" id="faq_id">

                    <div class="form-group">
                        <label>{{ __('dashboard.question_en') }}</label>

                        <input type="text"
                            class="form-control"
                            id="question_en"
                            name="question[en]">
                    </div>

                    <div class="form-group">
                        <label>{{ __('dashboard.question_ar') }}</label>

                        <input type="text"
                            class="form-control"
                            id="question_ar"
                            name="question[ar]">
                    </div>

                    <div class="form-group">
                        <label>{{ __('dashboard.answer_en') }}</label>

                        <textarea
                            class="form-control"
                            rows="5"
                            id="answer_en"
                            name="answer[en]"></textarea>
                    </div>

                    <div class="form-group">
                        <label>{{ __('dashboard.answer_ar') }}</label>

                        <textarea
                            class="form-control"
                            rows="5"
                            id="answer_ar"
                            name="answer[ar]"></textarea>
                    </div>

                    <div class="modal-footer">

                        <button type="button"
                            class="btn btn-secondary"
                            data-dismiss="modal">
                            <i class="ft-x"></i>
                            {{ __('dashboard.close') }}
                        </button>

                        <button type="submit"
                            class="btn btn-primary">
                            <i class="la la-check-square-o"></i>
                            {{ __('dashboard.save') }}
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>
