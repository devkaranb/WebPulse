@vite(['resources/css/growl.css'])
<div class="growl-container">

    <div class="growl growl-success {{$class}}" role="alert">
        <div class="growl-icon">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>
        <div class="growl-content">
            <h4 class="growl-title">{{ $title }}</h4>
            <p class="growl-message">
                {{$message}}
            </p>
        </div>
        <button class="growl-close" aria-label="Close">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    </div>
</div>