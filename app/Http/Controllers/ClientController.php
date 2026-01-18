<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Http\Requests\StoreClientRequest;
use App\Http\Requests\UpdateClientRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ClientController extends Controller
{

    public function index()
    {
        $clients = Client::all();
        return view('clients.index', compact('clients'));
    }
    public function create()
    {
        return view('clients.create');
    }
    public function store(StoreClientRequest $request)
    {
        $name = Str::slug($request->name, '_');
        $secureHash = Str::random(40);
        if ($request->hasFile('file_path')) {
            $fileName = $name . '_' . $request->ssn . '.pdf';
            $path = $request->file('file_path')->storeAs('clients_pdfs', $fileName, 'public');
        };
        $client = Client::create([
            'name' => $name,
            'ssn' => $request->ssn,
            'file_path' => $path,
            'secure_link' => $secureHash
        ]);
        return redirect()
            ->route('clients.show', $client->id)
            ->with('success', "Client Registered Successfully and QR Code Generated");
    }
    public function show(Client $client)
    {
        return view('clients.show', compact('client'));
    }
    public function destroy(Client $client)
    {
        //1- Delete Actual File From storage
        if (Storage::disk('public')->exists($client->file_path)) {
            Storage::disk('public')->delete($client->file_path);
        }
        //2- Delete Actual File From database
        $client->delete();
        //3- Redirect to Dashboard
        return redirect()->route('clients.index')->with('success', 'Client and his file deleted successfully');
    }
    public function verify($hash)
    {
        $client = Client::where('secure_link', $hash)->firstOrFail();
        return view('clients.verify', compact('client'));
    }
}
