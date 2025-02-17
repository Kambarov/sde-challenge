<?php

namespace App\Http\Controllers\Messages;

use App\Http\Controllers\Controller;
use App\Http\Requests\Messages\FilterMessagesRequest;
use App\Http\Requests\Messages\MessageActionRequest;
use App\Http\Resources\Messages\MessageCollectionResource;
use App\Http\Resources\Messages\MessageResource;
use App\Models\Message;
use App\Services\Messages\MessageService;
use Exception;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class MessageController extends Controller
{
    public function __construct(public readonly MessageService $service) {}

    /**
     * Display a listing of the resource.
     */
    public function index(FilterMessagesRequest $request): MessageCollectionResource
    {
        return new MessageCollectionResource(
            $this->service->all(
                limit: $request->get('limit', config('app.default_pagination')),
                search: $request->get('search'),
                tags: $request->get('tags', []),
                author: $request->get('author'),
                createdAtFrom: $request->get('created_at_from'),
                createdAtTo: $request->get('created_at_to')
            )
        );
    }

    /**
     * Store a newly created resource in storage.
     * @throws Exception
     */
    public function store(MessageActionRequest $request): MessageResource
    {
        DB::beginTransaction();

        try {
            $message = $this->service->create(
                authorId: $request->user()->id,
                text: $request->get('text'),
                tags: $request->get('tags')
            );

            DB::commit();

            return MessageResource::make($message);
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
    }

    /**
     * Store a newly created resource in storage.
     * @throws Exception
     */
    public function like(Message $message): MessageResource
    {
        $message = $this->service->like(
            userId: request()->user()->id,
            message: $message
        );

        return MessageResource::make($message);
    }

    /**
     * Update the specified resource in storage.
     * @throws Exception
     */
    public function update(MessageActionRequest $request, Message $message): MessageResource
    {
        DB::beginTransaction();

        try {
            $message = $this->service->update(
                message: $message,
                text: $request->get('text'),
                tags: $request->get('tags')
            );

            DB::commit();

            return MessageResource::make($message);
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Message $message): Response
    {
        $this->service->delete($message);

        return response()->noContent();
    }
}
