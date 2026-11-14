@extends('admin.dashboard')

@section('admin')

    <!-- Start Content-->
    <div class="container-fluid my-0">

        <!-- Form Validation -->
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">اضافه کردن درآمد</h5>
                    </div><!-- end card header -->

                    <div class="card-body">
                        <form action="{{ route('update.credit') }}" method="POST" class="row g-3">
                            @csrf

                            <input type="hidden" name="id" value="{{ $credit->id }}">
                            @if ($currentUser && $currentUser->status !== 'active')
                                <input type="hidden" name="user_id" value="{{ $currentUser->id }}">
                            @endif


                            <div class="col-md-6">
                                <label>Credit Account</label>
                                <select name="source_account_id" class="form-control">
                                    <option value="">انتخاب حساب</option>
                                    @foreach ($sourceAccounts as $account)
                                        <option value="{{ $account->id }}"
                                            {{ $credit->source_account_id == $account->id ? 'selected' : '' }}>
                                            {{ $account->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>


                            <div class="col-md-6">
                                <label class="form-label">اسم</label>

                                <select name="user_id" class="form-control">
                                    <option value="">انتخاب کاربر</option>

                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}" data-lastname="{{ $user->lastname }}" data-father-name="{{ $user->father_name }}" data-photo="{{ $user->photo ? asset('upload/user_images/' . $user->photo) : '' }}" @disabled($user->status === 'suspended') {{ $credit->user_id == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }}{{ $user->status === 'suspended' ? ' (Suspended)' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="validationDefault01" class="form-label">مقدار</label>
                                <input type="number" class="form-control" name="amount" value="{{ $credit->amount }}">
                            </div>

                            <div class="col-md-6">
                                <label for="validationDefault01" class="form-label">تاریخ</label>
                                <input type="date" class="form-control" name="date" value="{{ $credit->date }}">
                            </div>


                            <div class="col-md-6">
                                <label for="validationDefault02" class="form-label">نوت</label>
                                <textarea class="form-control" name="description">{{ $credit->description }}</textarea>



                                <div class="col-12 mt-3">
                                    <button class="btn btn-primary" type="submit">ذخیره</button>
                                </div>
                        </form>
                        @include('admin.pages.partials.selected_user_info')
                    </div> <!-- end card-body -->
                </div> <!-- end card-->
            </div> <!-- end col -->


        </div>



    </div> <!-- container-fluid -->

    </div>




    <script type="text/javascript">
        $(document).ready(function() {
            $('#myForm').validate({
                rules: {
                    user_id: {
                        required: true,
                    },


                },
                messages: {
                    user_id: {
                        required: 'Please Select User',
                    },


                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    element.closest('.form-group').append(error);
                },
                highlight: function(element, errorClass, validClass) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element, errorClass, validClass) {
                    $(element).removeClass('is-invalid');
                },
            });
        });
    </script>
@endsection
