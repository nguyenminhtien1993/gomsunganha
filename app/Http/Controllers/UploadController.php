<?php

namespace App\Http\Controllers;

use App\Models\Upload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StoreImage;  
class UploadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    private $imageModel;
    public function __construct(Upload $image)
    {
        $this->imageModel = $image;
    }
    public function index()
    {
        //
          $uploads = $this->imageModel::latest()->get();
        //  dd($uploads);
        return view('upload', compact('uploads'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    // public function store(Request $request)
    // {
    //     //
    //     {
    //     // Kiểm tra request có chứa file không? và có dáp ứng các yêu cầu không
    //     $request->validate([
    //         'files' => 'required|array', // Tên input là 'files[]' trong HTML
    //         'files.*' => 'required|image|mimes:jpg,jpeg,png|max:2048', // max = 2MB mỗi file
    //     ]);

    //     // Tạo biến mới để lưu đường dẫn và tên file gốc
    //     $storedFilePaths = []; // Array lưu đường dẫn các file đã lưu thành công
    //     $originalFilenames = []; // Array lưu tên gốc của các file
    //     $uploadedFiles = $request->file('files'); // Lấy array các đối tượng file đã upload
    //     $numberOfFiles = count($uploadedFiles); // Đếm số lượng file đã upload


    //     // Lặp qua từng file trong array $uploadedFiles
    //     foreach ($uploadedFiles as $file) {

    //         // Lấy tên file gốc từ client
    //         $originalFilename = $file->getClientOriginalName();
    //         $originalFilenames[] = $originalFilename; // Thêm tên gốc vào array

    //         // Chuẩn bị các phần của tên file
    //         $filenameWithoutExtension = pathinfo($originalFilename, PATHINFO_FILENAME); // Lấy tên file không có phần mở rộng
    //         $extension = $file->getClientOriginalExtension(); // Lấy phần mở rộng
          
    //         $directory = 'uploads'; // Thư mục lưu file trên disk
    //         $disk = 's3'; // Disk s3 sẽ sử dụng (được định nghĩa trong config/filesystems.php)

    //         // Xác định tên file duy nhất
    //         $finalFilename = $originalFilename; // Bắt đầu với tên gốc
    //         $counter = 1;

    //         // Kiểm tra xem file đã tồn tại chưa
    //         while (Storage::disk($disk)->exists($directory . '/' . $finalFilename)) {
    //             // Nếu tồn tại, tạo tên mới với hậu tố 1,2,3,...
    //             $finalFilename = $filenameWithoutExtension . '-' . $counter . '.' . $extension;
    //             $counter++;
    //         }

    //         // Lưu file bằng storeAs với tên file mới
    //         $storedFilePath = $file->storeAs($directory, $finalFilename, $disk); // Trả về đường dẫn tương đối: 'uploads/ten_file_cuoi_cung.jpg'
    //           $urlFilePath = Storage::disk($disk)->url($storedFilePath); // Trả về URL public của file
    //         $storedFilePaths[] = $urlFilePath; // Lưu URL của từng file vào array $storedFilePath; // Thêm đường dẫn file đã lưu vào array $storedFilePaths

         

    //         // Tạo bản ghi mới trong table uploads của database
    //         Upload::create([
    //             'filename' => $storedFilePath,
    //             'original_filename' => $originalFilename,
    //         ]);

    //     }

    //     // Chuyển hướng về trang trước đó
    //     return back()->with('success', 'You have successfully uploaded ' . $numberOfFiles . ' files')
    //         // Gửi kèm array các đường dẫn file đã lưu vào session flash data với key 'stored_paths'
    //         ->with('stored_paths', $storedFilePaths)
    //         // Gửi kèm array các tên file gốc vào session flash data với key 'original_filenames'
    //         ->with('original_filenames', $originalFilenames);
    // }
    // }
    public function store(StoreImage $request)
    {
        // Tạo biến mới để lưu đường dẫn và tên file gốc
        $storedFilePath = null;
        $originalFilename = null;
         // Kiểm tra xem request có chứa file với tên là 'file' không
        if ($request->hasFile('file')) {
            // Lấy đối tượng file từ request
            $file = $request->file('file');
            // Lấy tên file gốc từ client
            $originalFilename = $file->getClientOriginalName();
            // 3. Chuẩn bị các phần của tên file
            $filenameWithoutExtension = pathinfo($originalFilename, PATHINFO_FILENAME); // Lấy tên file không có phần mở rộng
            $extension = $file->getClientOriginalExtension(); // Lấy phần mở rộng
            $directory = 'uploads'; // Thư mục lưu file trên disk
            $disk = 's3'; // Disk sẽ sử dụng (được định nghĩa trong config/filesystems.php)
             // 4. Xác định tên file duy nhất
            $finalFilename = $originalFilename; // Bắt đầu với tên gốc
            $counter = 1;
             // Kiểm tra xem file đã tồn tại chưa
              while (Storage::disk($disk)->exists($directory . '/' . $finalFilename)) {
                // Nếu tồn tại, tạo tên mới với hậu tố 1,2,3,...
                $finalFilename = $filenameWithoutExtension . '-' . $counter . '.' . $extension;
                $counter++;
            }
            // $storedFilePath = $file->storeAs($directory, $finalFilename, $disk); // Trả về đường dẫn tương đối: 'uploads/ten_file_cuoi_cung.jpg'
       $storedFilePath = $file->storeAs($directory, $finalFilename, [
    'disk' => $disk,
    'visibility' => 'public',
]);
        $request->merge([
            'size' => $request->file->getSize(),
            'path' => $storedFilePath
        ]);
        
        $this->imageModel->create([
            'path'=>$storedFilePath,
            'original_filename'=>$originalFilename,
            'size'=>$request->size,
            'title'=>$request->title
        ]);
        return back()->with('success', 'Image Successfully Saved');
    }
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $upload = Upload::findOrFail($id);
        $disk='s3';
        // Storage::disk('s3')->setVisibility($upload->path, 'public'); // do ban đầu file được lưu với quyền private nên cần set lại quyền public trước khi lấy URL để truy cập
        if (Storage::disk($disk)->exists($upload->path)) {
            $fileUrl = Storage::disk($disk)->url($upload->path);
            return redirect($fileUrl);
        } else {
            return back()->with('error', 'File not found');
        }
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $upload = Upload::findOrFail($id); // Tìm bản ghi theo ID hoặc trả về lỗi 404 nếu không tìm thấy
        // dd( $upload->filename);
        $disk = 's3'; // Disk s3 sẽ sử dụng (được định nghĩa trong config/filesystems.php)
        // Xóa file khỏi storage
        if (Storage::disk($disk)->exists($upload->filename)) {
            Storage::disk($disk)->delete($upload->filename);
        }
        // Xóa bản ghi khỏi database
        $upload->delete();
        return back()->with('success', 'File deleted successfully');
        }
        
        public function download(string $id)
    {
        $upload = Upload::findOrFail($id);
          if (!Storage::disk('s3')->exists($upload->path)) {
        return back()->with('error', 'File not found');
    }

    $url = Storage::disk('s3')->temporaryUrl(
        $upload->path,
        now()->addMinutes(1),
        [
            'ResponseContentDisposition' => 'attachment; filename="'.$upload->original_filename.'"'
        ]
    );

    return redirect($url);
    }
}
