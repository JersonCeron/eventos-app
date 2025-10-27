<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    // 
    public function store(Request $request){
        $validated = $request->validate([
            'name' => 'required|string',
            'datetime' => 'required|date',
            'location' => 'required|string',
            'total_tickets' => 'required|integer|min:1',
            'ticket_price' => 'required|numeric|min:0',
            'image_url' => 'nullable|string',
        ]);

        if (empty($validated['image_url'])) {
             $validated['image_url'] = asset('images/default-event.jpeg');
        }
        $validated['remaining_tickets'] = $validated['total_tickets'];

        $event = Event::create($validated);
        return response()->json($event, 201);
    }

    public function index(){
        return Event::all();
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'name' => 'string',
            'datetime' => 'date',
            'location' => 'string',
            'total_tickets' => 'integer|min:1',
            'ticket_price' => 'numeric|min:0',
            'image_url' => 'nullable|string',  
        ]);

        $event->update($validated);
        return response()->json($event);
    }

    public function destroy(Event $event)
    {
        $event->delete();
        return response()->json(['message' => 'Evento eliminado']);
    }

    public function sellTicket(Event $event)
    {
        if ($event->remaining_tickets > 0) {
            $event->decrement('remaining_tickets');
            return response()->json(['message' => 'Boleto vendido']);
        }

        return response()->json(['message' => 'No hay boletos disponibles'], 400);
    }
}
