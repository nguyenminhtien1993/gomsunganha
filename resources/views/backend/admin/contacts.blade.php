@extends('backend.admin.layouts.app')

@push('css')
<style>
.table {
  border-collapse: collapse;
  width: 100%;
}

.table,
.table th,
.table td {
  border: 1px solid #ccc;
  text-align: left;
}

.table th,
.table td {
  padding: 0.75rem;
}

.table th {
  background-color: #f8f9fa;
  font-weight: 600;
}

.table tbody tr:hover {
  background-color: #f8f9fa;
}

.card {
  box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
}

.badge {
  font-size: 0.75em;
}

.text-truncate-custom {
  max-width: 200px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
</style>
@endpush

@section('content')
<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">
                            <i class="fas fa-envelope mr-2"></i>Quản lý liên hệ
                            <small class="text-muted">({{ $contacts->total() }} liên hệ)</small>
                        </h4>
                       
                    </div>
                    
                    <div class="card-body">
                        @if($contacts->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">STT</th>
                                        <th style="width: 15%;">Họ tên</th>
                                        <th style="width: 20%;">Email</th>
                                        <th style="width: 20%;">Chủ đề</th>
                                        <th style="width: 15%;">Tin nhắn</th>
                                        <th style="width: 10%;">Thời gian</th>
                                        <th style="width: 15%;">Hành động</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($contacts as $index => $contact)
                                    <tr>
                                        <td>{{ $contacts->firstItem() + $index }}</td>
                                        <td>
                                            <strong>{{ $contact->name }}</strong>
                                        </td>
                                        <td>
                                            <a href="mailto:{{ $contact->email }}" class="text-primary">
                                                {{ $contact->email }}
                                            </a>
                                        </td>
                                        <td>
                                            <span class="text-truncate-custom" title="{{ $contact->subject }}">
                                                {{ $contact->subject }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="text-truncate-custom" title="{{ $contact->message }}">
                                                {{ Str::limit($contact->message, 100) }}
                                            </div>
                                            @if(strlen($contact->message) > 100)
                                            <small>
                                                <a href="#" class="text-info" 
                                                   data-bs-toggle="modal" 
                                                   data-bs-target="#messageModal-{{ $contact->id }}">
                                                   Xem toàn bộ
                                                </a>
                                            </small>
                         
                                            @endif
                                        </td>
                                        <td>
                                            <small>
                                                <strong>{{ $contact->created_at->format('d/m/Y') }}</strong><br>
                                                {{ $contact->created_at->format('H:i') }}
                                            </small>
                                            <br>
                                            <span class="text-muted" style="font-size: 0.8em;">
                                                {{ $contact->created_at->diffForHumans() }}
                                            </span>
                                        </td>
                                        <td>
                                            <div><a href="{{ route('delete.contact', $contact->id) }}" class="btn btn-danger delete-contact" >Xóa</a>||<a href="http://" class="btn btn-success">Đã phản hồi</a></div>
                                            
                                        </td>
                                    </tr>
                                    
                                    <!-- Modal for full message -->
                                    @if(strlen($contact->message) > 100)
                                    <div class="modal fade" id="messageModal-{{ $contact->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Tin nhắn từ {{ $contact->name }}</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <strong>Email:</strong> {{ $contact->email }}<br>
                                                        <strong>Chủ đề:</strong> {{ $contact->subject }}<br>
                                                        <strong>Thời gian:</strong> {{ $contact->created_at->format('d/m/Y H:i') }}
                                                    </div>
                                                    <div>
                                                        <strong>Nội dung:</strong>
                                                        <div class="border p-3 mt-2 bg-light">
                                                            {{ $contact->message }}
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <a href="mailto:{{ $contact->email }}?subject=Re: {{ $contact->subject }}" 
                                                       class="btn btn-primary">
                                                        <i class="fas fa-reply"></i> Trả lời qua Email
                                                    </a>
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    
                                    @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-4">
                            {{ $contacts->onEachSide(2)->appends(request()->query())->links('pagination::bootstrap-5') }}
                        </div>
                        @else
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Chưa có liên hệ nào</h5>
                            <p class="text-muted">Khi khách hàng gửi liên hệ, chúng sẽ hiển thị ở đây.</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Auto refresh every 5 minutes to check for new contacts
setTimeout(function() {
    window.location.reload();
}, 300000);

// Add some interactivity
document.addEventListener('DOMContentLoaded', function() {
    // Highlight new contacts (less than 1 hour old)
    const rows = document.querySelectorAll('tbody tr');
    const oneHourAgo = new Date();
    oneHourAgo.setHours(oneHourAgo.getHours() - 1);
    
    rows.forEach(row => {
        const timeCell = row.cells[5];
        if (timeCell) {
            const timeText = timeCell.textContent;
            if (timeText.includes('minutes ago') || timeText.includes('phút trước')) {
                row.style.backgroundColor = '#e8f5e8';
                row.style.border = '2px solid #28a745';
            }
        }
    });
});
</script>
 <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    

@endpush