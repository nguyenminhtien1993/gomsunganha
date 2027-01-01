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
<h3 style="text-align:center;color:blue" class="mt-2">DANH SÁCH SẢN PHẨM</h3>
<a href="{{ route('products.create') }}" class="btn btn-primary" style="margin-left: 50px">+ Thêm mới</a>
<!-- Button trigger modal -->

<div class="container mt-3">
  <table id="resizeMe" class="resizable-table table table-hover">
    <thead>
       <tr id="header-row">
        <th class="draggable-table" data-column="0">STT</th>
        <th class="draggable-table" data-column="1">Tên sản phẩm</th>
        <th class="draggable-table" data-column="2">Danh mục</th>
        <th class="draggable-table" data-column="3">Giá</th>
        <th class="draggable-table" data-column="5">Hình ảnh</th>
        
        <th class="draggable-table" data-column="4">Trạng thái</th>
        <th class="draggable-table" data-column="6">Hành động</th>
            
      </tr>
    </thead>
    <tbody>
         @foreach($data as $product)
        <tr>
            <td>{{ $product->id}}</td>
            <td>{{ $product->name }}</td>
            <td>{{ $product->category->name }}</td>
            <td>@if ($product->sale_price>0)
              <del>{{ number_format($product->price) }}</del>
              @else
              {{ number_format($product->price) }}
            @endif | <span class="label label-success">{{number_format($product->sale_price)}}</span></td>
            <td><img src="{{ asset('backend/img/products/'.$product->image) }}" alt="{{ $product->name }}" width="50px" height="50px"></td>
            <td>{{ $product->status==0? 'Ẩn' : 'Hiển thị' }}</td>
            <td style="text-align: center">
                <a class="btn btn-primary" href="{{ route('products.edit', $product->id) }}">Sửa</a>
                <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline;" class="delete-form">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Xóa</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
  
  </table>
 <div class="row mt-4">
    <div class="col-md-6 d-flex align-items-center">
        {{-- <div class="text-muted">
            Hiển thị {{ $cat->firstItem() }} đến {{ $cat->lastItem() }} trong tổng số {{ $cat->total() }} kết quả
        </div> --}}
    </div>
    <div class="col-md-6">
        <div class="d-flex justify-content-end">
            {{ $data->links('pagination::bootstrap-5') }}
        </div>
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
                    if(!confirm('Bạn có chắc chắn muốn xóa sản phẩm này?')) {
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
