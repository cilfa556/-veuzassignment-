<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Company;
use App\Http\Requests\EmployeeRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::with(['company', 'creator', 'updater']);

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%")
                    ->orWhere('mobile_number', 'LIKE', "%{$search}%")
                    ->orWhereHas('company', function ($q2) use ($search) {
                        $q2->where('name', 'LIKE', "%{$search}%");
                    });
            });
        }

        $employees = $query->latest()->paginate(10);

        if ($request->has('search')) {
            $employees->appends(['search' => $request->search]);
        }

        return view('admin.employees.index', compact('employees'));
    }

    public function create()
    {
        $companies = Company::all();
        return view('admin.employees.create', compact('companies'));
    }

    public function store(EmployeeRequest $request)
    {
        $validated = $request->validated();
        
        if ($request->hasFile('image')) {
            $imagePath = $this->optimizeImage($request->file('image'), 'employees');
            $validated['image'] = $imagePath;
        }

        $validated['created_by'] = auth()->id();
        $validated['updated_by'] = auth()->id();

        Employee::create($validated);

        return redirect()->route('employees.index')
            ->with('success', 'Employee created successfully.');
    }

    public function show(Employee $employee)
    {
        $employee->load(['company', 'creator', 'updater']);
        return view('admin.employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        $companies = Company::all();
        return view('admin.employees.edit', compact('employee', 'companies'));
    }

    public function update(EmployeeRequest $request, Employee $employee)
    {
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            if ($employee->image) {
                Storage::disk('public')->delete($employee->image);
            }
            $imagePath = $this->optimizeImage($request->file('image'), 'employees');
            $validated['image'] = $imagePath;
        }

        $validated['updated_by'] = auth()->id();
        $employee->update($validated);

        return redirect()->route('employees.index')
            ->with('success', 'Employee updated successfully.');
    }

    public function destroy(Employee $employee)
    {
        if ($employee->image) {
            Storage::disk('public')->delete($employee->image);
        }

        $employee->delete();

        return redirect()->route('employees.index')
            ->with('success', 'Employee deleted successfully.');
    }


    private function optimizeImage($image, $folder = 'employees', $quality = 80)
    {

        $filename = time() . '_' . uniqid() . '.webp';
        $path = storage_path('app/public/' . $folder . '/' . $filename);

        $directory = storage_path('app/public/' . $folder);
        if (!file_exists($directory)) {
            mkdir($directory, 0755, true);
        }

        $imageInfo = getimagesize($image);
        $sourceImage = null;

        if ($imageInfo) {
            switch ($imageInfo['mime']) {
                case 'image/jpeg':
                    $sourceImage = imagecreatefromjpeg($image);
                    break;
                case 'image/png':
                    $sourceImage = imagecreatefrompng($image);
                    break;
                case 'image/gif':
                    $sourceImage = imagecreatefromgif($image);
                    break;
                case 'image/webp':
                    $sourceImage = imagecreatefromwebp($image);
                    break;
                default:
                    $sourceImage = imagecreatefromstring(file_get_contents($image));
                    break;
            }
        }

        if (!$sourceImage) {
            $path = $image->store($folder, 'public');
            return $path;
        }

        $width = imagesx($sourceImage);
        $height = imagesy($sourceImage);

        if (!imageistruecolor($sourceImage)) {
            $trueColorImage = imagecreatetruecolor($width, $height);

            imagealphablending($trueColorImage, false);
            imagesavealpha($trueColorImage, true);

            imagecopy($trueColorImage, $sourceImage, 0, 0, 0, 0, $width, $height);
            imagedestroy($sourceImage);
            $sourceImage = $trueColorImage;
        }

        $maxSize = 300;
        if ($width > $maxSize || $height > $maxSize) {
            $ratio = min($maxSize / $width, $maxSize / $height);
            $newWidth = (int)($width * $ratio);
            $newHeight = (int)($height * $ratio);

            $resizedImage = imagecreatetruecolor($newWidth, $newHeight);

            imagealphablending($resizedImage, false);
            imagesavealpha($resizedImage, true);

            imagecopyresampled($resizedImage, $sourceImage, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
            imagedestroy($sourceImage);
            $sourceImage = $resizedImage;
        }

        imagewebp($sourceImage, $path, $quality);
        imagedestroy($sourceImage);

        return $folder . '/' . $filename;
    }
}
