<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    private function rules(): array
    {
        return [
            'name' => 'required|string|max:100',
            'place' => 'nullable|string|max:100',
            'rating' => 'required|integer|min:1|max:5',
            'text' => 'required|string|max:1000',
            'is_visible' => 'sometimes|boolean',
        ];
    }

    private function messages(): array
    {
        return [
            'name.required' => 'Nama pelanggan wajib diisi.',
            'rating.required' => 'Rating wajib dipilih.',
            'text.required' => 'Isi testimoni wajib diisi.',
        ];
    }

    public function index(): View
    {
        $testimonials = Testimonial::latest()->get();

        return view('admin.testimoni.index', compact('testimonials'));
    }

    public function create(): View
    {
        return view('admin.testimoni.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules(), $this->messages());
        $data['is_visible'] = $request->boolean('is_visible');

        Testimonial::create($data);

        return redirect()
            ->route('admin.testimoni.index')
            ->with('success', 'Testimoni berhasil ditambahkan.');
    }

    public function edit(Testimonial $testimonial): View
    {
        return view('admin.testimoni.edit', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $data = $request->validate($this->rules(), $this->messages());
        $data['is_visible'] = $request->boolean('is_visible');

        $testimonial->update($data);

        return redirect()
            ->route('admin.testimoni.index')
            ->with('success', 'Testimoni berhasil diperbarui.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->delete();

        return redirect()
            ->route('admin.testimoni.index')
            ->with('success', 'Testimoni berhasil dihapus.');
    }
}
