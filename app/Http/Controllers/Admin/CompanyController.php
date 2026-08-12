<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Http\Requests\CompanyRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        $query = Company::with(['creator', 'updater']);

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('contact_number', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }

        $companies = $query->latest()->paginate(10);

        if ($request->has('search')) {
            $companies->appends(['search' => $request->search]);
        }

        return view('admin.companies.index', compact('companies'));
    }

    public function create()
    {
        return view('admin.companies.create');
    }

    public function store(CompanyRequest $request)
    {
        $validated = $request->validated();

        if ($request->hasFile('logo')) {
            $logoPath = $this->optimizeImage($request->file('logo'), 'companies');
            $validated['logo'] = $logoPath;
        }

        $validated['created_by'] = auth()->id();
        $validated['updated_by'] = auth()->id();

        Company::create($validated);

        return redirect()->route('companies.index')
            ->with('success', 'Company created successfully.');
    }

    public function show(Company $company)
    {
        $company->load(['creator', 'updater', 'employees']);
        return view('admin.companies.show', compact('company'));
    }

    public function edit(Company $company)
    {
        return view('admin.companies.edit', compact('company'));
    }

    public function update(CompanyRequest $request, Company $company)
    {
        $validated = $request->validated();
        if ($request->hasFile('logo')) {
            if ($company->logo) {
                Storage::disk('public')->delete($company->logo);
            }
            $logoPath = $this->optimizeImage($request->file('logo'), 'companies');
            $validated['logo'] = $logoPath;
        }

        $validated['updated_by'] = auth()->id();
        $company->update($validated);

        return redirect()->route('companies.index')
            ->with('success', 'Company updated successfully.');
    }

    public function destroy(Company $company)
    {

        if ($company->employees()->count() > 0) {
            return back()->with('error', 'Cannot delete company that has employees.');
        }

        if ($company->logo) {
            Storage::disk('public')->delete($company->logo);
        }

        $company->delete();

        return redirect()->route('companies.index')
            ->with('success', 'Company deleted successfully.');
    }

    private function optimizeImage($image, $folder = 'companies', $quality = 80)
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

        $maxSize = 500;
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