<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Services\DtoMapper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::orderBy('identifiant')->get();

        $payload = $clients->map(function (Client $client) {
            return DtoMapper::clientToDto($client);
        })->values();

        return response()->json($payload, 200);
    }

    public function show($identifiant)
    {
        if (empty($identifiant)) {
            return $this->badRequest("Identifiant requis.");
        }

        $client = $this->findByIdentifiant($identifiant);
        if (!$client) {
            return $this->notFound("Client introuvable.");
        }

        return response()->json(DtoMapper::clientToDto($client), 200);
    }

    public function store(Request $request)
    {
        $data = DtoMapper::clientFromPayload($this->payload($request));

        $validator = Validator::make($data, [
            'identifiant' => 'required|max:50|unique:clients,identifiant',
            'nom' => 'required|max:100',
            'email' => 'nullable|email|max:100',
        ]);

        if ($validator->fails()) {
            return $this->badRequest($validator->errors()->first());
        }

        $client = Client::create($data);

        return response()
            ->json(DtoMapper::clientToDto($client), 201)
            ->header('Location', url('api/clients/' . $client->identifiant));
    }

    public function update(Request $request, $identifiant)
    {
        $data = DtoMapper::clientFromPayload($this->payload($request));

        if (!empty($data['identifiant']) && !empty($identifiant) && strcasecmp($data['identifiant'], $identifiant) !== 0) {
            return $this->badRequest("L'identifiant de l'URL ne correspond pas au corps de la requete.");
        }

        $data['identifiant'] = empty($identifiant)
            ? $data['identifiant']
            : $identifiant;

        if (empty($data['identifiant'])) {
            return $this->badRequest("Identifiant requis.");
        }

        $client = $this->findByIdentifiant($data['identifiant']);
        if (!$client) {
            return $this->notFound("Client introuvable.");
        }

        $validator = Validator::make($data, [
            'identifiant' => 'required|max:50|unique:clients,identifiant,' . $client->id,
            'nom' => 'required|max:100',
            'email' => 'nullable|email|max:100',
        ]);

        if ($validator->fails()) {
            return $this->badRequest($validator->errors()->first());
        }

        $client->fill([
            'identifiant' => $data['identifiant'],
            'nom' => $data['nom'],
            'email' => $data['email'],
        ]);
        $client->save();

        return response()->json(DtoMapper::clientToDto($client), 200);
    }

    public function destroy($identifiant)
    {
        if (empty($identifiant)) {
            return $this->badRequest("Identifiant requis.");
        }

        $client = $this->findByIdentifiant($identifiant);
        if ($client) {
            $client->delete();
        }

        return response()->json(null, 204);
    }

    protected function payload(Request $request)
    {
        $content = $request->json()->all();

        if (empty($content)) {
            $content = $request->all();
        }

        return $content;
    }

    protected function findByIdentifiant($identifiant)
    {
        return Client::where('identifiant', $identifiant)->first();
    }

    protected function badRequest($message)
    {
        return response()->json(['message' => $message], 400);
    }

    protected function notFound($message)
    {
        return response()->json(['message' => $message], 404);
    }
}
