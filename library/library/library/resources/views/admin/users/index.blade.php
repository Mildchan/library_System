@extends('layouts.app')

@section('content')
<div class="container mt-4">
  <h3 class="page-title">จัดการผู้ใช้ <span>(Users)</span></h3>

  {{-- Alerts --}}
  @if(session('ok'))
    <div class="alert alert-success">{{ session('ok') }}</div>
  @elseif(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
  @endif

  <div class="d-flex justify-content-between align-items-center mb-3">
    <div></div>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
      <i class="bi bi-plus-lg"></i> เพิ่มผู้ใช้ใหม่
    </a>
  </div>

  <div class="card border-0 shadow-sm">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-primary">
            <tr>
              <th class="text-center" style="width: 80px">#</th>
              <th>ชื่อผู้ใช้</th>
              <th>อีเมล</th>
              <th style="width: 12%">สิทธิ์</th>
              <th style="width: 14%">วันที่สมัคร</th>
              <th class="text-center" style="width: 18%">การจัดการ</th>
            </tr>
          </thead>
          <tbody>
            @forelse($users as $i => $u)
              <tr>
                <td class="text-center">
                  {{ ($users->currentPage()-1)*$users->perPage() + ($i+1) }}
                </td>
                <td class="fw-semibold">{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
                <td>{{ ucfirst($u->role) }}</td>
                <td>{{ optional($u->created_at)->format('d/m/Y') }}</td>
                <td class="text-center">
                  <a href="{{ route('admin.users.edit', $u->id) }}" class="btn btn-sm btn-outline-warning me-1">แก้ไข</a>

                  <form id="delForm{{ $u->id }}" action="{{ route('admin.users.destroy', $u->id) }}" method="POST" class="d-inline-block">
                    @csrf @method('DELETE')
                    <button type="button" class="btn btn-sm btn-outline-danger"
                            onclick="confirmDelete({{ $u->id }})">ลบ</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="text-center text-muted py-4">ไม่มีข้อมูลผู้ใช้</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="mt-3 d-flex justify-content-center">
    {{ $users->links() }}
  </div>
</div>

{{-- SweetAlert via CDN (ไม่ต้องติดตั้งแพ็กเกจ) --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  function confirmDelete(id) {
    Swal.fire({
      title: 'ยืนยันการลบ?',
      text: 'คุณแน่ใจหรือไม่ว่าต้องการลบผู้ใช้นี้',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#cc0000',
      cancelButtonColor: '#6c757d',
      confirmButtonText: 'ลบ',
      cancelButtonText: 'ยกเลิก'
    }).then((r) => {
      if (r.isConfirmed) {
        document.getElementById('delForm' + id).submit();
      }
    });
  }
</script>
@endsection
