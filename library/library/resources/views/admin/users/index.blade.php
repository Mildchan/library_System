@extends('layouts.app')

@section('css_before')
<style>
  :root {
    --tni-blue: #003366;
    --tni-blue-light: #005bb5;
    --tni-gray: #6b7280;
    --tni-bg: #f5f7fa;
    --danger: #d32f2f;
  }

  body { background: var(--tni-bg); }

  /* ===== HERO HEADER ===== */
  .hero {
    background: #fff;
    border-top: 6px solid var(--tni-blue);
    border-radius: 20px;
    text-align: center;
    padding: 60px 0 70px;
    margin: 50px auto;
    max-width: 1100px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.06);
  }
  .hero h1 {
    font-weight: 800;
    font-size: 2.4rem;
    color: var(--tni-blue);
    margin-bottom: .3rem;
  }
  .hero span {
    color: var(--tni-gray);
    font-size: 1rem;
  }

  /* ===== CARD ===== */
  .card {
    border: none;
    border-radius: 18px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.05);
  }

  /* ===== TABLE (TNI Blue Minimal Pro) ===== */
  .table {
    border-collapse: separate;
    border-spacing: 0 12px;
    width: 100%;
  }

  thead th {
    background: #fff;
    color: var(--tni-blue);
    font-weight: 800;
    text-transform: none;
    padding: 1rem 1.2rem;
    font-size: 1rem;
    border-bottom: 3px solid var(--tni-blue);
    text-align: center;
  }

  thead th:first-child {
    border-top-left-radius: 12px;
  }
  thead th:last-child {
    border-top-right-radius: 12px;
  }

  tbody tr {
    background: #fff;
    border-radius: 14px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.05);
    transition: all 0.25s ease;
  }

  tbody tr:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 16px rgba(0,0,0,0.08);
  }

  tbody td {
    border-top: none !important;
    padding: 1rem 1.2rem;
    vertical-align: middle;
  }

  /* ===== BUTTONS ===== */
  .btn-add {
    background: var(--tni-blue);
    border: none;
    color: #fff;
    font-weight: 600;
    border-radius: 8px;
    transition: all .3s ease;
    padding: 0.5rem 1.1rem;
  }

  .btn-add:hover {
    background: var(--tni-blue-light);
    transform: translateY(-2px);
  }

  .action-icon {
    width: 36px;
    height: 36px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    font-size: 1.1rem;
    border: 1.8px solid transparent;
    transition: all .25s ease;
  }

  .action-icon.edit {
    color: #f9a825;
    border-color: #f9a825;
  }
  .action-icon.edit:hover {
    background: #f9a825;
    color: #fff;
  }

  .action-icon.delete {
    color: var(--danger);
    border-color: var(--danger);
  }
  .action-icon.delete:hover {
    background: var(--danger);
    color: #fff;
  }

  /* ===== PAGINATION ===== */
  .pagination .page-item.active .page-link {
    background-color: var(--tni-blue);
    border-color: var(--tni-blue);
  }

  .pagination .page-link {
    color: var(--tni-blue);
    border-radius: 8px;
  }

  .pagination .page-link:hover {
    background-color: var(--tni-blue-light);
    color: #fff;
  }
</style>
@endsection

@section('content')

{{-- ===== HERO HEADER ===== --}}
<section class="hero">
  <div class="container">
    <h1>จัดการผู้ใช้</h1>
    <span>(Users Management)</span>
  </div>
</section>

{{-- ===== MAIN CONTENT ===== --}}
<div class="container content-section mb-5">
  <div class="card border-0">
    <div class="card-body p-4">
      <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.users.create') }}" class="btn btn-add">
          <i class="bi bi-plus-lg"></i> เพิ่มผู้ใช้ใหม่
        </a>
      </div>

      <div class="table-responsive">
        <table class="table align-middle text-center">
          <thead>
            <tr>
              <th>ลำดับ</th>
              <th>ชื่อผู้ใช้</th>
              <th>อีเมล</th>
              <th>สิทธิ์</th>
              <th>วันที่สมัคร</th>
              <th>การจัดการ</th>
            </tr>
          </thead>
          <tbody>
            @forelse($users as $i=>$u)
              <tr>
                <td>{{ ($users->currentPage()-1)*$users->perPage()+($i+1) }}</td>
                <td class="fw-semibold">{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
                <td>
                  @if($u->role==='admin')
                    <span class="badge bg-danger px-3 py-2">Admin</span>
                  @elseif($u->role==='librarian')
                    <span class="badge bg-primary px-3 py-2">Librarian</span>
                  @else
                    <span class="badge bg-secondary px-3 py-2">User</span>
                  @endif
                </td>
                <td>{{ optional($u->created_at)->format('d/m/Y') }}</td>
                <td>
                  <a href="{{ route('admin.users.edit',$u->id) }}" class="action-icon edit" title="แก้ไข">
                    <i class="bi bi-pencil"></i>
                  </a>
                  <button type="button" class="action-icon delete" title="ลบ" onclick="confirmDelete({{ $u->id }})">
                    <i class="bi bi-trash"></i>
                  </button>
                  <form id="delForm{{ $u->id }}" action="{{ route('admin.users.destroy',$u->id) }}" method="POST" class="d-none">
                    @csrf @method('DELETE')
                  </form>
                </td>
              </tr>
            @empty
              <tr><td colspan="6" class="text-muted py-4">ไม่มีข้อมูลผู้ใช้</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="mt-4 d-flex justify-content-center">
        {{ $users->links() }}
      </div>
    </div>
  </div>
</div>

{{-- ===== SweetAlert Confirm ===== --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function confirmDelete(id){
  Swal.fire({
    title: 'ยืนยันการลบ?',
    text: 'คุณแน่ใจหรือไม่ว่าต้องการลบผู้ใช้นี้',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#cc0000',
    cancelButtonColor: '#6c757d',
    confirmButtonText: 'ลบ',
    cancelButtonText: 'ยกเลิก'
  }).then(r=>{
    if(r.isConfirmed) document.getElementById('delForm'+id).submit();
  });
}
</script>
@endsection






