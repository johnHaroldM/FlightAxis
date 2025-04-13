<?php

namespace App\Http\Controllers;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ClientController extends Controller
{
      // Display a listing of the clients
      public function index()
      {
          // Fetch all clients ordered by client_name
          $clients = Client::orderBy('client_name')->get();
          
          // Return the 'clients.index' view with the clients data
          return view('clients.index', compact('clients'));
      }
  
      // Show the form for creating a new client
      public function create()
      {
          // Return the 'clients.create' view
          return view('clients.create');
      }
  
      // Store a newly created client in the database
      public function store(Request $request)
      {
          // Validate the incoming data
          $request->validate([
              'client_name' => 'required|string|max:255'
          ]);
  
          // Create a new client
          Client::create([
              'client_name' => $request->client_name
          ]);
  
          // Redirect to clients.index with a success message
          return redirect()->route('clients.index')
              ->with('success', 'Client added successfully');
      }
  
      // Show the form for editing the specified client
      public function edit(Client $client)
      {
          // Return the 'clients.edit' view with the client data
          return view('clients.edit', compact('client'));
      }
  
      // Update the specified client in the database
      public function update(Request $request, Client $client)
      {
          // Validate the incoming data
          $request->validate([
              'client_name' => 'required|string|max:255'
          ]);
  
          // Update the client's details
          $client->update([
              'client_name' => $request->client_name
          ]);
  
          // Redirect to clients.index with a success message
          return redirect()->route('clients.index')
              ->with('success', 'Client updated successfully');
      }
  
      // Delete the specified client from the database
      public function destroy(Client $client)
      {
          // Check if the client has any invoices
          if ($client->invoices()->count() > 0) {
              // If the client has invoices, don't allow deletion
              return redirect()->route('clients.index')
                  ->with('error', 'Cannot delete client with existing invoices');
          }
      
          // Soft delete the client
          $client->delete();
      
          // Redirect to clients.index with a success message
          return redirect()->route('clients.index')
              ->with('success', 'Client soft deleted successfully');
      }
      public function trashed()
      {
          Log::info('Trashed method called');
          
          try {
              $clients = Client::onlyTrashed()->orderBy('deleted_at', 'desc')->get();
              Log::info('Trashed clients count: ' . $clients->count());
              
              $html = view('clients.partials.trashed', compact('clients'))->render();
              Log::info('HTML generated successfully');
              
              return response()->json([
                  'html' => $html
              ]);
          } catch (\Exception $e) {
              Log::error('Error in trashed method: ' . $e->getMessage());
              Log::error($e->getTraceAsString());
              
              return response()->json([
                  'html' => '<div class="alert alert-danger">Error: ' . $e->getMessage() . '</div>'
              ], 500);
          }
      }
      
      

}
