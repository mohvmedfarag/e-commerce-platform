<!-- Create FAQ Modal -->
<div class="modal fade" id="createFaqModal" tabindex="-1" role="dialog"
    aria-labelledby="createFaqModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg" role="document">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="createFaqModalLabel">
                    {{ __('dashboard.create_faq') }}
                </h5>

                <button type="button" class="close" data-dismiss="modal"
                    aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">

                <div id="create-faq-errors"></div>

                <form id="create-faq-form">

                    @csrf

                    <div class="form-group">
                        <label>{{ __('dashboard.question_en') }}</label>

                        <input type="text"
                            class="form-control"
                            name="question[en]"
                            placeholder="{{ __('dashboard.question_en') }}">
                    </div>

                    <div class="form-group">
                        <label>{{ __('dashboard.question_ar') }}</label>

                        <input type="text"
                            class="form-control"
                            name="question[ar]"
                            placeholder="{{ __('dashboard.question_ar') }}">
                    </div>

                    <div class="form-group">
                        <label>{{ __('dashboard.answer_en') }}</label>

                        <textarea
                            class="form-control"
                            rows="5"
                            name="answer[en]"
                            placeholder="{{ __('dashboard.answer_en') }}"></textarea>
                    </div>

                    <div class="form-group">
                        <label>{{ __('dashboard.answer_ar') }}</label>

                        <textarea
                            class="form-control"
                            rows="5"
                            name="answer[ar]"
                            placeholder="{{ __('dashboard.answer_ar') }}"></textarea>
                    </div>

                    <div class="modal-footer">

                        <button type="button"
                            class="btn btn-secondary"
                            data-dismiss="modal">
                            <i class="ft-x"></i>
                            {{ __('dashboard.close') }}
                        </button>

                        <button type="submit"
                            class="btn btn-success">
                            <i class="la la-check-square-o"></i>
                            {{ __('dashboard.save') }}
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>
