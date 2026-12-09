<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certification;
use App\Support\HandlesUploads;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CertificationController extends Controller
{
    use HandlesUploads;

    public function index(): View
    {
        $certifications = Certification::query()
            ->orderBy('display_order')
            ->orderByDesc('issue_date')
            ->paginate(10);

        return view('admin.certifications.index', [
            'certifications' => $certifications,
        ]);
    }

    public function create(): View
    {
        return view('admin.certifications.form', [
            'certification' => new Certification(['display_order' => 0]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['image'] = $this->storeUpload($request->file('image'), 'certifications');
        $data['certificate_file'] = $this->storeUpload($request->file('certificate_file'), 'certifications/documents');

        Certification::query()->create($data);

        return redirect()
            ->route('admin.certifications.index')
            ->with('status', 'Sertifikasi berhasil ditambahkan.');
    }

    public function edit(Certification $certification): View
    {
        return view('admin.certifications.form', [
            'certification' => $certification,
        ]);
    }

    public function update(Request $request, Certification $certification): RedirectResponse
    {
        $data = $this->validated($request);
        $data['image'] = $this->storeUpload($request->file('image'), 'certifications', $certification->image);
        $data['certificate_file'] = $this->storeUpload(
            $request->file('certificate_file'),
            'certifications/documents',
            $certification->certificate_file,
        );

        $certification->update($data);

        return redirect()
            ->route('admin.certifications.index')
            ->with('status', 'Sertifikasi berhasil diperbarui.');
    }

    public function destroy(Certification $certification): RedirectResponse
    {
        $this->deleteUpload($certification->image);
        $this->deleteUpload($certification->certificate_file);
        $certification->delete();

        return redirect()
            ->route('admin.certifications.index')
            ->with('status', 'Sertifikasi berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'issuer' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
            'issue_date' => ['required', 'date'],
            'expiry_date' => ['nullable', 'date', 'after_or_equal:issue_date'],
            'credential_id' => ['nullable', 'string', 'max:255'],
            'credential_url' => ['nullable', 'url', 'max:2048'],
            'description' => ['nullable', 'string'],
            'display_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:4096'],
            'certificate_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:8192'],
        ]);
    }
}
