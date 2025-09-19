<!-- Subscribe Start -->
<div class="container-fluid subscribe py-5">
    <div class="container text-center py-5">
        <div class="mx-auto text-center" style="max-width: 900px;">
            <h5 class="subscribe-title px-3">Subscribe</h5>
            <h1 class="text-white mb-4">Our Newsletter</h1>
            <p class="text-white mb-5">Lorem ipsum dolor sit amet consectetur adipisicing elit. Laborum tempore nam, architecto doloremque velit explicabo? Voluptate sunt eveniet fuga eligendi! Expedita laudantium fugiat corrupti eum cum repellat a laborum quasi.
            </p>
            <div class="position-relative mx-auto">
                <form class="form w-100" id="pageForm2" action="#" >
                    <input class="form-control border-primary rounded-pill w-100 py-3 ps-4 pe-5" type="text" id="n_email" name="email" placeholder="Your email">
                    <button type="button" id="form_submit2" class="btn btn-primary rounded-pill position-absolute top-0 end-0 py-2 px-4 mt-2 me-2">
                        <span class="indicator-label" id="formSubmit">Subscribe</span>
                        <span class="indicator-progress d-none">Please wait...
                            <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                        </span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    let saveNewsletterDataURL = "{{url('/newsletter/')}}";
</script>
<script src="{{ asset('public/js/pages/users/newsletter.js') }}"></script>
<!-- Subscribe End -->