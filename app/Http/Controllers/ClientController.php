<?php

namespace App\Http\Controllers;
use App\Models\Activity;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ClientController extends Controller
{
      // Display a listing of the clients
 public function index()
{
    // Fetch all clients with their addresses, ordered by client_name
    $clients = Client::with('address')->orderBy('client_name')->get();
    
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
        'client_name' => 'required|string|max:255',
        'building_no' => 'nullable|string|max:50',
        'street' => 'nullable|string|max:255',
        'city' => 'nullable|string|max:100',
        'region' => 'nullable|string|max:100',
        'postal_code' => 'nullable|string|max:20',
        'country' => 'nullable|string|max:100'
    ]);

    // Create a new client and get the instance
    $client = Client::create([
        'client_name' => $request->client_name
    ]);

    // Create the associated address if at least one address field is provided
    if ($request->filled('building_no') || $request->filled('street') || 
        $request->filled('city') || $request->filled('region') || 
        $request->filled('postal_code') || $request->filled('country')) {
        
        $client->address()->create([
            'building_no' => $request->building_no,
            'street' => $request->street,
            'city' => $request->city,
            'region' => $request->region,
            'postal_code' => $request->postal_code,
            'country' => $request->country
        ]);
    }

    // Redirect to clients.index with a success message
    return redirect()->route('clients.index')
        ->with('success', 'Client added successfully with address information');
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
              'client_name' => 'required|string|max:255',
              'building_no' => 'nullable|string|max:255',
              'street' => 'nullable|string|max:255',
              'city' => 'nullable|string|max:255',
              'region' => 'nullable|string|max:255',
              'postal_code' => 'nullable|string|max:255',
              'country' => 'nullable|string|max:255',
          ]);
      
          // Update the client
          $client->update([
              'client_name' => $request->client_name
          ]);
      
          // Prepare address data
          $addressData = $request->only([
              'building_no',
              'street',
              'city',
              'region',
              'postal_code',
              'country'
          ]);
      
          // Update or create the address
          $address = $client->address()->first(); // For hasMany; use ->address if hasOne
      
          if ($address) {
              $address->update($addressData);
          } else {
              $client->address()->create($addressData);
          }
      
          // Redirect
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
                  'html' => '<div class="alert alert-danger">' . e($this->errorMessage($e, 'Could not load the deleted clients.')) . '</div>'
              ], 500);
          }
      }
      
public function forceDelete($id)
{
    $client = Client::onlyTrashed()->findOrFail($id);

    // Check for invoices and receipts before force deleting -- including trashed ones, which
    // invoices() skips and which would otherwise be deleted for good along with the client.
    if ($client->hasBusinessRecords()) {
        return back()->with('error', 'Cannot permanently delete a client that still has invoices or receipts (including ones in the trash).');
    }

    $client->forceDelete();

    return back()->with('success', 'Client permanently deleted.');
}

// 1. Add this method to your Controller (e.g., ClientController.php)

public function restore($id)
{
    Log::info('Restore method called for client ID: ' . $id);

    try {
        $client = Client::onlyTrashed()->findOrFail($id);
        $client->restore();

        // Log activity (this used to call the Activity *controller* and fail after every restore)
        Activity::create([
            'user_id'    => auth()->id(),
            'type'       => 'client',
            'action'     => 'restore',
            'description'=> 'Restored client "' . $client->client_name . '"',
            'metadata'   => ['client_id' => $client->id, 'client_name' => $client->client_name],
        ]);

        Log::info('Client restored successfully: ' . $client->client_name);

        return response()->json([
            'success' => true,
            'message' => 'Client "' . $client->client_name . '" has been restored successfully.'
        ]);
    } catch (\Exception $e) {
        Log::error('Error in restore method: ' . $e->getMessage());
        Log::error($e->getTraceAsString());

        return response()->json([
            'success' => false,
            'message' => $this->errorMessage($e, 'Error restoring client.')
        ], 500);
    }
}


public function restoreAll()
{
    Log::info('Restore all method called');
    
    try {
        $count = Client::onlyTrashed()->count();
        Client::onlyTrashed()->restore();
        
        Log::info('All clients restored successfully. Count: ' . $count);
        
        return response()->json([
            'success' => true,
            'message' => $count . ' client(s) have been restored successfully.'
        ]);
    } catch (\Exception $e) {
        Log::error('Error in restore all method: ' . $e->getMessage());
        Log::error($e->getTraceAsString());
        
        
        return response()->json([
            'success' => false,
            'message' => $this->errorMessage($e, 'Error restoring clients.')
        ], 500);
    }
}

}
