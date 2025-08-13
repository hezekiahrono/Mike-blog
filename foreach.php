 <div class="form-group">

    <label for="division">Level</label>
    <p class="text-muted">Please select the division(s) the subject is taught within.</p>
    @foreach($divisions as $division)
 @if($event->tags->contains('id', $tag->id)
        <label class="checkbox-inline">
                <input type="checkbox" id="tag_id" name="tag_id[]" value="{{$tag->id}}" checked> {{$tag->name}}
            </label>
    @else 
            <label class="checkbox-inline">
            <input type="checkbox" id="tag_id" name="tag_id[]" value="{{$tag->id}}"> {{$tag->name}}
            </label>
    @endif 
    @endforeach     