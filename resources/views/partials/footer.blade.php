@php
    $siteSetting = \App\Models\SiteSetting::first();
@endphp
<footer class="footer">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <script>document.write(new Date().getFullYear())</script> © {{ !empty($siteSetting) ? $siteSetting->site_name : 'MDSoftwares' }}.
            </div>
            <div class="col-sm-6">
                <div class="text-sm-end d-none d-sm-block">
                    {!! !empty($siteSetting) ? ($siteSetting->footer_text ?? 'Design & Develop by <a href="https://mdsoftwares.com" target="_blank">MDSoftwares</a>') : 'Design & Develop by <a href="https://mdsoftwares.com" target="_blank">MDSoftwares</a>' !!}
                </div>
            </div>
        </div>
    </div>
</footer>