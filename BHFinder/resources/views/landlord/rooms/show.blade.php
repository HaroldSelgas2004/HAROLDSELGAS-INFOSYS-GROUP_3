@extends('layouts.landlord')

@section('title', $room->name)

@section('content')
<div class="container-fluid py-4 position-relative" style="background-color:#fff;">

    {{-- Back Button --}}
    <a href="{{ 
        $room->type === 'solo' ? route('landlord.solo') : 
        ($room->type === 'duo' ? route('landlord.duo') : 
        ($room->type === 'squad' ? route('landlord.squad') : route('landlord.alltype')))
    }}" 
       class="btn btn-light position-absolute" 
       style="top:15px; right:20px; z-index:1050; border-radius:50%; box-shadow:0 2px 5px rgba(0,0,0,0.2);">
        <i class="fas fa-times"></i>
    </a>

    <div class="row">
        {{-- Left Info Section --}}
        <div class="col-md-3 pr-4">
            <h2 class="font-weight-bold text-uppercase" style="letter-spacing:1px;">
                {{ $room->name }}
            </h2>
            <p class="text-muted" style="font-size:14px; line-height:1.6;">
                {{ $room->description }}
            </p>
            <p><strong>Location:</strong> {{ $room->location }}</p>
            <p><strong>Price:</strong> ₱{{ number_format($room->price, 2) }}</p>

            {{-- Buttons for Landlord --}}
            <div class="mt-4">
                <a href="{{ route('landlord.room.edit', $room->id) }}" class="btn btn-primary btn-block">
                    <i class="fas fa-edit"></i> Edit
                </a>

                <form action="{{ route('landlord.room.destroy', $room->id) }}" method="POST" class="mt-2" 
                      onsubmit="return confirm('Are you sure you want to delete this room?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-block">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </form>
            </div>
        </div>

        {{-- Right Image Section with Carousel --}}
        <div class="col-md-9">
            @if($room->photos->isNotEmpty())
                <div id="roomCarousel" class="carousel slide shadow-sm rounded" data-ride="carousel">
                    
                    {{-- Indicators --}}
                    <ol class="carousel-indicators">
                        @foreach($room->photos as $index => $photo)
                            <li data-target="#roomCarousel" 
                                data-slide-to="{{ $index }}" 
                                class="{{ $index === 0 ? 'active' : '' }}">
                            </li>
                        @endforeach
                    </ol>

                    {{-- Images --}}
                    <div class="carousel-inner">
                        @foreach($room->photos as $index => $photo)
                            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                <img src="{{ asset('storage/' . $photo->path) }}" 
                                     class="d-block w-100 rounded" 
                                     style="max-height:500px; object-fit:cover;" 
                                     alt="Room photo {{ $index+1 }}">
                            </div>
                        @endforeach
                    </div>

                    {{-- Controls --}}
                    <a class="carousel-control-prev" href="#roomCarousel" role="button" data-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="sr-only">Previous</span>
                    </a>
                    <a class="carousel-control-next" href="#roomCarousel" role="button" data-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="sr-only">Next</span>
                    </a>
                </div>
            @else
                <img src="{{ asset('images/default.jpg') }}" 
                     class="img-fluid w-100 rounded shadow-sm" 
                     style="max-height:500px; object-fit:cover;" 
                     alt="Default Room">
            @endif
        </div>
    </div>

    {{-- ✅ Comment Section --}}
    <div class="row mt-5">
        <div class="col-md-12">
            <h4>Comments</h4>

            {{-- Comment Form --}}
            @auth
                <form action="{{ route('rooms.comments.store', $room->id) }}" method="POST" class="mb-4">
                    @csrf
                    <div class="form-group">
                        <textarea name="content" class="form-control" rows="3" placeholder="Write a comment..." required></textarea>
                        <input type="hidden" name="parent_id" value=""> {{-- default for top-level --}}
                    </div>
                    <button type="submit" class="btn btn-primary mt-2">Post Comment</button>
                </form>
            @else
                <p class="text-muted">Please <a href="{{ route('login') }}">login</a> to comment.</p>
            @endauth

            {{-- List of Comments --}}
            @forelse($room->comments->where('parent_id', null) as $comment)
                <div class="border rounded p-3 mb-3">
                    <strong>{{ $comment->user->name }}</strong> 
                    <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                    <p class="mb-1">{{ $comment->content }}</p>

                    {{-- ✅ Dropdown for Edit/Delete --}}
                    @canany(['update','delete'], $comment)
                        <div class="dropdown d-inline">
                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="commentMenu{{ $comment->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                •••
                            </button>
                            <div class="dropdown-menu" aria-labelledby="commentMenu{{ $comment->id }}">
                                @can('update', $comment)
                                    <a class="dropdown-item" href="#" data-toggle="modal" data-target="#editCommentModal{{ $comment->id }}">Edit</a>
                                @endcan
                                @can('delete', $comment)
                                    <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" onsubmit="return confirm('Delete this comment?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger">Delete</button>
                                    </form>
                                @endcan
                            </div>
                        </div>
                    @endcanany

                    {{-- ✅ Reply Form --}}
                    @auth
                        <form action="{{ route('rooms.comments.store', $room->id) }}" method="POST" class="mt-2">
                            @csrf
                            <div class="input-group">
                                <input type="text" name="content" class="form-control" placeholder="Write a reply..." required>
                                <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                                <button class="btn btn-sm btn-outline-primary" type="submit">Reply</button>
                            </div>
                        </form>
                    @endauth

                    {{-- ✅ Nested Replies --}}
                    @if($comment->replies->count())
                        <div class="ml-4 mt-2">
                            @foreach($comment->replies as $reply)
                                <div class="border rounded p-2 mb-2 bg-light">
                                    <strong>{{ $reply->user->name }}</strong>
                                    <small class="text-muted">{{ $reply->created_at->diffForHumans() }}</small>
                                    <p class="mb-1">{{ $reply->content }}</p>

                                    {{-- Reply edit/delete --}}
                                    @canany(['update','delete'], $reply)
                                        <div class="dropdown d-inline">
                                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="replyMenu{{ $reply->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                •••
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="replyMenu{{ $reply->id }}">
                                                @can('update', $reply)
                                                    <a class="dropdown-item" href="#" data-toggle="modal" data-target="#editCommentModal{{ $reply->id }}">Edit</a>
                                                @endcan
                                                @can('delete', $reply)
                                                    <form action="{{ route('comments.destroy', $reply->id) }}" method="POST" onsubmit="return confirm('Delete this reply?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger">Delete</button>
                                                    </form>
                                                @endcan
                                            </div>
                                        </div>
                                    @endcanany
                                </div>

                                {{-- Edit Reply Modal --}}
                                <div class="modal fade" id="editCommentModal{{ $reply->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                  <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <form action="{{ route('comments.update', $reply->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Reply</h5>
                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                            </div>
                                            <div class="modal-body">
                                                <textarea name="content" class="form-control" rows="3" required>{{ $reply->content }}</textarea>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-success">Save Changes</button>
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                            </div>
                                        </form>
                                    </div>
                                  </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Edit Comment Modal --}}
                <div class="modal fade" id="editCommentModal{{ $comment->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <form action="{{ route('comments.update', $comment->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Comment</h5>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <textarea name="content" class="form-control" rows="3" required>{{ $comment->content }}</textarea>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-success">Save Changes</button>
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            </div>
                        </form>
                    </div>
                  </div>
                </div>
            @empty
                <p class="text-muted">No comments yet. Be the first to comment!</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
