@extends('layouts.app')

@section('content')
<div class="card shadow">
    <div class="card-header bg-primary text-white d-flex justify-content-between">
        <h4>Danh sách sinh viên</h4>
        <a href="{{ route('students.create') }}" class="btn btn-light btn-sm">
            <i class="fas fa-plus"></i> Thêm sinh viên
        </a>
    </div>
    <div class="card-body">
        <table class="table table-hover table-bordered">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Họ tên</th>
                    <th>Email</th>
                    <th>Tổng tín chỉ</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($students as $student)
                <tr>
                    <td>{{ $student->id }}</td>
                    <td><strong>{{ $student->name }}</strong></td>
                    <td>{{ $student->email }}</td>
                    <td><span class="badge bg-info">{{ $student->total_credits ?? 0 }} / 18</span></td>
                    <td>
                        <a href="{{ route('enrollments.create') }}" class="btn btn-sm btn-success">
                            Đăng ký môn
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="d-flex justify-content-center">
            {{ $students->links() }}
        </div>
    </div>
</div>
@endsection