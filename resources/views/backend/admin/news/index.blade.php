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
  text-align: center
  
}

.table th,
.table td {
  padding: 0.5rem;
}

.table th {
  position: relative;
   cursor: grab;
      user-select: none;
      
}   
   .table th:active {
      cursor: grabbing;
    }

.resizer {
  position: absolute;
  top: 0;
  right: 0;
  width: 5px;
  cursor: col-resize;
  user-select: none;
}

.resizer:hover,
.resizing {
  border-right: 2px solid blue;
}

.dragging {
  background-color: #f0f0f0;
}
</style>
@endpush
@section('content')
<h3 style="text-align:center;color:blue" class="mt-2">DANH SÁCH TIN TỨC</h3>
<a href="{{ route('news.create') }}" class="btn btn-primary" style="margin-left: 50px">+ Thêm tin tức mới</a>
<!-- Button trigger modal -->

<div class="container mt-3">
  <table id="resizeMe" class="resizable-table table table-hover">
    <thead>
       <tr id="header-row">
        <th class="draggable-table" data-column="0">STT</th>
        <th class="draggable-table" data-column="1">Tiêu đề</th>
        <th class="draggable-table" data-column="2">Danh mục</th>
        <th class="draggable-table" data-column="3">Trạng thái</th>
        <th class="draggable-table" data-column="4">Lượt xem</th>
        <th class="draggable-table" data-column="5">Hình ảnh</th>
        <th class="draggable-table" data-column="6">Ngày xuất bản</th>
        <th class="draggable-table" data-column="7">Hành động</th>
            
      </tr>
    </thead>
    <tbody>
         @foreach($news as $news_item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ Str::limit($news_item->title, 50) }}</td>
            <td>{{ $news_item->category_name }}</td>
            <td>
                <span class="badge {{ $news_item->status == 'published' ? 'bg-success' : ($news_item->status == 'draft' ? 'bg-warning' : 'bg-secondary') }}">
                    {{ ucfirst($news_item->status) }}
                </span>
            </td>
            <td>{{ $news_item->views ?? 0 }}</td>
            <td>
                @if($news_item->image)
                    <img src="{{ asset('backend/img/news/' . $news_item->image) }}" alt="{{ $news_item->title }}" width="50px" height="50px" style="object-fit: cover;">
                @else
                    <span class="text-muted">Chưa có ảnh</span>
                @endif
            </td>
            <td>{{ $news_item->published_at ? $news_item->published_at->format('d/m/Y') : 'Chưa xuất bản' }}</td>
            <td style="text-align: center">
                <a class="btn btn-info btn-sm" href="{{ route('news.show', $news_item->id) }}">Xem</a>
                <a class="btn btn-primary btn-sm" href="{{ route('news.edit', $news_item->id) }}">Sửa</a>
              <form action="{{ route('news.destroy', $news_item->id) }}" 
      method="POST" 
      style="display:inline;" 
      onsubmit="return confirm('Xóa là mất luôn, không quay xe được. Bạn chắc chưa?')">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
</form>
            </td>
        </tr>
        @endforeach
    </tbody>
  
  </table>
 <div class="row mt-4">
    <div class="col-md-6 d-flex align-items-center">
        <div class="text-muted">
            Tổng số: {{ $news->count() }} tin tức
        </div>
    </div>
    <div class="col-md-6">
        @if($news instanceof \Illuminate\Pagination\LengthAwarePaginator)
            <div class="d-flex justify-content-end">
                {{ $news->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>

</div>
@endsection
@push('script')
    <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            @if(session('success'))
                Toastify({
                    text: "{{ session('success') }}",
                    duration: 3000,
                    gravity: "top",
                    position: "right",
                    backgroundColor: "#28a745",
                }).showToast();
            @endif
             @if(session('error'))
                Toastify({
                    text: "{{ session('error') }}",
                    duration: 3000,
                    gravity: "top",
                    position: "right",
                    backgroundColor: "#dc3545",
                }).showToast();
            @endif

            // Confirm before delete
            document.querySelectorAll('.delete-form').forEach(function(form) {
                form.addEventListener('submit', function(e) {
                    if(!confirm('Bạn có chắc chắn muốn xóa tin tức này?')) {
                        e.preventDefault();
                    }
                });
            });
        });
    </script>
    {{-- co giản độ rộng cột --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
  const makeTableResizableAndSortable = function (table) {
    const tableBody = table.querySelector('tbody');

    // Make rows sortable
    const rowsSortable = new Sortable(tableBody, {
      animation: 150,
    });

    // Make columns and table header cells draggable using interact.js
    const headers = table.querySelectorAll('th');
    interact(headers).draggable({
      // Enable both left and right edges for dragging
      edges: { left: true, right: true, bottom: false, top: false },
      listeners: {
        start(event) {
          const target = event.target;
          target.classList.add('dragging');
        },
        move(event) {
          const target = event.target;
          const dx = event.dx;
          target.style.transform = `translate(${dx}px)`;
        },
        end(event) {
          const target = event.target;
          target.style.transform = '';
          target.classList.remove('dragging');
        },
      },
    }).resizable({
      // Enable right edge for resizing
      edges: { right: true },
      restrictEdges: {
        outer: 'parent',
      },
      restrictSize: {
        min: { width: 50 },
      },
      listeners: {
        move(event) {
          const target = event.target;
          const width = parseFloat(target.style.width) || 0;
          target.style.width = width + event.dx + 'px';
        },
      },
    });
  };

  const tables = document.querySelectorAll('.resizable-table');
  tables.forEach(function (table) {
    makeTableResizableAndSortable(table);
  });
});



document.addEventListener('DOMContentLoaded', function () {
const createResizableTable = function (table) {
const cols = table.querySelectorAll('th');
[].forEach.call(cols, function (col) {
// Add a resizer element to the column
const resizer = document.createElement('div');
resizer.classList.add('resizer');


// Set the height
resizer.style.height = `${table.offsetHeight}px`;


col.appendChild(resizer);


createResizableColumn(col, resizer);
});
};


const createResizableColumn = function (col, resizer) {
let x = 0;
let w = 0;


const mouseDownHandler = function (e) {
x = e.clientX;


const styles = window.getComputedStyle(col);
w = parseInt(styles.width, 10);


document.addEventListener('mousemove', mouseMoveHandler);
document.addEventListener('mouseup', mouseUpHandler);


resizer.classList.add('resizing');
};


const mouseMoveHandler = function (e) {
const dx = e.clientX - x;
col.style.width = `${w + dx}px`;
};


const mouseUpHandler = function () {
resizer.classList.remove('resizing');
document.removeEventListener('mousemove', mouseMoveHandler);
document.removeEventListener('mouseup', mouseUpHandler);
};


resizer.addEventListener('mousedown', mouseDownHandler);
};


createResizableTable(document.getElementById('resizeMe'));
});
    </script>
@endpush
