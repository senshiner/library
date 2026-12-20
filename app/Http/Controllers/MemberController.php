<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status', 'all');

        if (! in_array($status, ['all', 'active', 'inactive'], true)) {
            $status = 'all';
        }

        $members = Member::withCount([
            'borrows as active_borrows_count' => fn ($query) => $query
                ->whereIn('status', ['borrowed', 'overdue']),
        ])
            ->when($search !== '', function ($query) use ($search) {
                $term = '%'.addcslashes($search, '\\%_').'%';
                $query->where(function ($query) use ($term) {
                    $query->where('name', 'like', $term)
                        ->orWhere('email', 'like', $term)
                        ->orWhere('phone', 'like', $term);
                });
            })
            ->when($status !== 'all', fn ($query) => $query->where('status', $status))
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('members.index', compact('members', 'search', 'status'));
    }

    public function create()
    {
        return view('members.create', [
            'member' => new Member([
                'join_date' => today(),
                'status' => 'active',
            ]),
        ]);
    }

    public function store(Request $request)
    {
        Member::create($this->validatedMemberData($request));

        return redirect()->route('members.index')
            ->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function show(Member $member)
    {
        $member->load([
            'borrows' => fn ($query) => $query->with('book')->latest('borrow_date')->limit(20),
        ]);

        return view('members.show', compact('member'));
    }

    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $member->update($this->validatedMemberData($request, $member));

        return redirect()->route('members.show', $member)
            ->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function destroy(Member $member)
    {
        if ($member->borrows()->exists()) {
            return back()->with(
                'error',
                'Anggota yang sudah memiliki riwayat peminjaman tidak dapat dihapus agar riwayat tetap utuh.'
            );
        }

        $member->delete();

        return redirect()->route('members.index')
            ->with('success', 'Anggota berhasil dihapus.');
    }

    private function validatedMemberData(Request $request, ?Member $member = null): array
    {
        $request->merge([
            'name' => trim((string) $request->input('name', '')),
            'email' => mb_strtolower(trim((string) $request->input('email', ''))),
            'phone' => trim((string) $request->input('phone', '')) ?: null,
            'address' => trim((string) $request->input('address', '')) ?: null,
        ]);

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email:rfc',
                'max:255',
                Rule::unique('members', 'email')->ignore($member),
            ],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[+0-9][0-9\s().-]{5,19}$/'],
            'address' => ['nullable', 'string', 'max:500'],
            'join_date' => ['required', 'date', 'before_or_equal:today'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);
    }
}
