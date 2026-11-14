@extends('admin.dashboard')

@section('admin')

    <!-- Start Content-->
    <div class="container-fluid my-0">

        <!-- Form Validation -->
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">ویرایش درآمد</h5>
                    </div><!-- end card header -->

                    <div class="card-body">
                        <form action="{{ route('update.income') }}" method="POST" class="row g-3">
                            @csrf

                            <input type="hidden" name="id" value="{{ $editdata->id }}">

                            <div class="col-md-6">
                                <label class="form-label">حساب درآمد</label>
                                <select name="category_id" class="form-control">
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" {{ $editdata->category_id == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">اسم</label>
                                <select name="creditor_name" class="form-control">
                                    @if ($currentCreditor)
                                        <option value="{{ $currentCreditor->name }}" selected disabled>{{ $currentCreditor->name }} ({{ ucfirst($currentCreditor->status) }})</option>
                                    @endif
                                    @foreach ($users as $user)
                                        <option value="{{ $user->name }}"
                                            @disabled($user->status === 'suspended')
                                            {{ $editdata->creditor_name == $user->name ? 'selected' : '' }}>
                                            {{ $user->name }}{{ $user->status === 'suspended' ? ' (Suspended)' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                                @if ($currentCreditor)
                                    <input type="hidden" name="creditor_name" value="{{ $currentCreditor->name }}">
                                @endif
                            </div>

                            <div class="col-md-6">
                                <label for="validationDefault01" class="form-label">مقدار</label>
                                <input type="number" class="form-control" name="amount" value="{{ $editdata->amount }}">
                            </div>

                            <div class="col-md-6">
                                <label for="validationDefault01" class="form-label">تاریخ</label>
                                <input type="date" class="form-control" name="date" value="{{ $editdata->date }}">
                            </div>


                            <div class="col-md-6">
                                <label for="validationDefault02" class="form-label">نوت</label>
                                <textarea class="form-control" name="note">{{ $editdata->note }}</textarea>



                                <div class="col-12 mt-3">
                                    <button class="btn btn-primary" type="submit">ذخیره</button>
                                </div>
                        </form>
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
                    name: {
                        required: true,
                    },
                    father_name: {
                        required: true,
                    },


                },
                messages: {
                    name: {
                        required: 'Please Enter customer name',
                    },
                    father_name: {
                        required: 'Please Enter User father_name',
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
