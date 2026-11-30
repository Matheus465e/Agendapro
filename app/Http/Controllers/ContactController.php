<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class ContactController extends Controller
{
    public function exportPdf()
    {
        $contacts = auth()->user()->contacts()->latest()->get();

        $pdf = Pdf::loadView('contacts.pdf', compact('contacts'));

        return $pdf->download('minha_agenda.pdf');
    }

    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = auth()->user()->contacts();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        $contacts = $query->latest()->get();

        return view('contacts.index', compact('contacts', 'search'));
    }

    public function create()
    {
        return view('contacts.create');
    }

    public function edit(Contact $contact)
    {
        if ($contact->user_id !== auth()->id()) {
            abort(403, 'Acesso negado.');
        }

        return view('contacts.edit', compact('contact'));
    }

    public function update(Request $request, Contact $contact)
    {
        if ($contact->user_id !== auth()->id()) {
            abort(403, 'Acesso negado.');
        }

        $data = $request->all();

        if ($request->hasFile('photo')) {
            if ($contact->photo) {
                Storage::disk('public')->delete($contact->photo);
            }

            $data['photo'] = $request->file('photo')->store('contacts', 'public');
        }

        $contact->update($data);

        return redirect()->route('contacts.index')
            ->with('update', 'Contato atualizado com sucesso!');
    }

    public function destroy(Contact $contact)
    {
        if ($contact->user_id !== auth()->id()) {
            abort(403);
        }

        $contact->delete();

        return redirect()->route('contacts.index')
            ->with('delete', 'Contato removido com sucesso!');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email',
            'type' => 'required',
            'notes' => 'nullable',
            'photo' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('contacts', 'public');
        }

        auth()->user()->contacts()->create($data);

        return redirect()->route('contacts.index')
            ->with('success', 'Contato cadastrado com sucesso!');
    }
}
