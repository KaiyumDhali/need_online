@auth
    @php
        $companySetting = \App\Models\CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
        $data['company_name'] = $companySetting->company_name;
        $data['company_address'] = $companySetting->company_address;
        $data['factory_address'] = $companySetting->factory_address;
        $data['company_mobile'] = $companySetting->company_mobile;
        $data['company_logo_one'] = $companySetting->company_logo_two;
        $imagePath = public_path(Storage::url($data['company_logo_one']));
        $imageDataUri = 'data:' . mime_content_type($imagePath) . ';base64,' . base64_encode(file_get_contents($imagePath));
    @endphp
@endauth

<style>
    .pdf-header-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 8px;
    }
    .pdf-header-table td {
        vertical-align: middle;
        padding: 0;
    }
    .pdf-header-logo {
        width: 90px;
        text-align: center;
    }
    .pdf-header-logo img {
        height: 60px;
        max-width: 85px;
    }
    .pdf-header-info {
        text-align: center;
    }
    .pdf-header-info h5 {
        margin: 0 0 2px 0;
        text-transform: uppercase;
        font-size: 15px;
    }
    .pdf-header-info p {
        margin: 0;
        font-size: 10px;
        line-height: 1.4;
    }
    .pdf-header-spacer {
        width: 90px;
    }
</style>

<table class="pdf-header-table">
    <tr>
        <td class="pdf-header-logo">
            <img src="{{ $imageDataUri }}" alt="{{ $data['company_name'] }}">
        </td>
        <td class="pdf-header-info">
            <h5>{{ $data['company_name'] }}</h5>
            <p>
                {{ $data['company_address'] }}
                @if (!empty($data['factory_address']))
                    <br>{{ $data['factory_address'] }}
                @endif
                <br>{{ $data['company_mobile'] }}
            </p>
        </td>
        <td class="pdf-header-spacer"></td>
    </tr>
</table>
<hr style="border: 0; border-top: 1px solid #333; margin: 6px 0 10px 0;">