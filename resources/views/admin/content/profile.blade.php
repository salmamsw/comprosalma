<form action="{{ route('profile.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="form-group">
        <label for="inputName">Full Name</label>
        <input type="text" class="form-control" id="inputName" name="name"
               value="{{ $profile->name ?? '' }}">
    </div>
    <div class="form-group">
        <label for="inputEmail">Email</label>
        <input type="email" class="form-control" id="inputEmail" name="email"
               value="{{ $profile->email ?? '' }}">
    </div>
    <div class="form-group">
        <label for="inputBio">Bio</label>
        <textarea class="form-control" id="inputBio" name="bio" rows="3">{{ $profile->bio ?? '' }}</textarea>
    </div>
    <div class="form-group">
        <label for="avatar">Profile Picture</label>
        <input type="file" class="form-control" name="avatar">
        @if(isset($profile->avatar))
            <img src="{{ asset('storage/'.$profile->avatar) }}" width="100" class="mt-2">
        @endif
    </div>
    <button type="submit" class="btn btn-primary">Submit</button>
</form>
