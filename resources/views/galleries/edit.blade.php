<html>
    @extends('dashboard.main')
    <head>
        <link  rel="stylesheet" href="{{asset('assets/css/forms.css')}}" />
@section('css')
@endsection
</head>
 @section('content')
<div class="main-container">
    <!-- Author: FormBold Team -->
    <!-- Learn More: https://formbold.com -->
    
    <div class="form-wrapper">
       

        <form
             action="{{ url('galleries/'.$gallery->id.'update/') }}" 
        enctype="multipart/form-data"
        method="POST"
        >
            <!-- Title and Description -->
            <div class="form-header">
                <h2 class="form-title">Gallery Update Form</h2>
                <p class="form-description"> All required fields are marked with *.
                </p>
            </div>

            <!-- Requester Information -->
              @csrf
              @method('PUT')
           
          
 <div class="form-group">
                <label for="address" class="form-label">Caption*</label>
                <input
                    type="text"
                    name="caption"
                    value="{{$gallery->caption}}"
                    id="address"
                    class="form-input"
                    required
                />
            </div>


           

           
           

            

           
          
           

            <!-- Attachments -->
            <div class="form-group">
                <img src="{{ asset($gallery->image)}}" style="width:70px; height:70px;">
                <label for="attachments" class="form-label"
                    >Upload Supporting Files</label
                >
                <input
                    type="file"
                    name="image"
                    id="attachments"
                    accept=".pdf,.jpg,.jpeg,.png,.docx"
                    class="form-input"
                />
            </div>

            <!-- Acknowledgment / Consent -->
            <div class="consent-group">
                <input
                    type="checkbox"
                    id="acknowledgment"
                    class="form-checkbox"
                    required
                />
                <label for="acknowledgment" class="consent-label">
                    I confirm the above information is accurate and required for
                    official processing.
                </label>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="submit-btn">Submit Request</button>
        </form>
    </div>
</div>
 

</html>
@endsection
@section('scripts')
@endsection