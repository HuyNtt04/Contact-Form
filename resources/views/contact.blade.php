@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="well" style="margin-top: 50px; padding: 30px; background-color: #f5f5f5; border: 1px solid #e3e3e3; border-radius: 4px;">
                    <h2 style="margin-bottom: 20px; padding-bottom: 10px; border-bottom: 2px solid #337ab7;">Liên Hệ Với Chúng Tôi</h2>

                    @if(session('success'))
                        <div class="alert alert-success">
                            <strong>Thành công!</strong> {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('contact.store') }}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label>Họ tên <span style="color: red;">*</span></label>
                            <input name="name" type="text" class="form-control"
                                   value="{{ old('name') }}" placeholder="Nhập họ tên của bạn" required>
                            @error('name')
                            <span style="color: red; font-size: 12px;">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Email <span style="color: red;">*</span></label>
                            <input name="email" type="email" class="form-control"
                                   value="{{ old('email') }}" placeholder="name@example.com" required>
                            @error('email')
                            <span style="color: red; font-size: 12px;">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Số điện thoại</label>
                            <input name="phone" type="tel" class="form-control"
                                   value="{{ old('phone') }}" placeholder="09xxxxxxxx">
                            @error('phone')
                            <span style="color: red; font-size: 12px;">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Vấn đề cần hỗ trợ <span style="color: red;">*</span></label>
                            <select name="subject" class="form-control" required>
                                <option value="" disabled selected>-- Chọn chủ đề --</option>
                                <option value="support" {{ old('subject') == 'support' ? 'selected' : '' }}>Hỗ trợ kỹ thuật</option>
                                <option value="sales" {{ old('subject') == 'sales' ? 'selected' : '' }}>Tư vấn bán hàng</option>
                                <option value="collaboration" {{ old('subject') == 'collaboration' ? 'selected' : '' }}>Hợp tác</option>
                                <option value="other" {{ old('subject') == 'other' ? 'selected' : '' }}>Khác</option>
                            </select>
                            @error('subject')
                            <span style="color: red; font-size: 12px;">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Nội dung tin nhắn <span style="color: red;">*</span></label>
                            <textarea name="message" class="form-control" rows="5"
                                      placeholder="Nhập nội dung bạn cần hỗ trợ..." required>{{ old('message') }}</textarea>
                            @error('message')
                            <span style="color: red; font-size: 12px;">{{ $message }}</span>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg btn-block">Gửi Tin Nhắn</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <style>
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .btn-block {
            display: block;
            width: 100%;
            margin-top: 20px;
        }
    </style>
@endsection
