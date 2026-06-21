<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8" />
    <title>Soma Agro Poultry Farm | Invoice Print</title>
    <style>
        /* Print button styles */
        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin: 20px auto;
        }
        
        .action-buttons button,
        .action-buttons a {
            padding: 10px 20px;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-family: Arial, sans-serif;
        }
        
        #print-button {
            background-color: #4CAF50;
            color: white;
        }
        
        #print-button:hover {
            background-color: #45a049;
        }
        
        #back-button {
            background-color: #2196F3;
            color: white;
        }
        
        #back-button:hover {
            background-color: #0b7dda;
        }
        
        /* Hide buttons when printing */
        @media print {
            .action-buttons {
                display: none !important;
            }
        }

        .item_table {
            border: solid 1px black;
            border-collapse: collapse;
            width: 100%;
            min-height: 530px;
        }

        .item_table thead tr th {
            border: solid 1px black;
            border-collapse: collapse;
            font-size: 18px;
            line-height: 20px;
            padding: 10px;
            text-align: left;
            font-weight: bold;
        }

        .item_table tbody tr td {
            border: solid 1px black;
            border-top: 0px;
            border-bottom: 0px;
            border-collapse: collapse;
            font-size: 18px;
            line-height: 20px;
            padding: 15px 10px;
            text-align: left;
            vertical-align: top;
        }

        .item_table tbody tr td:nth-child(7),
        .item_table tbody tr td:nth-child(8),
        .item_table tbody tr td:nth-child(9){
            text-align: right;
        }

        .item_table tbody tr:nth-last-child(2) td {
            height: 100%;
            border-bottom: solid 1px black;
        }

        .item_table tbody tr:last-child td {
            padding: 10px;
            font-weight: bold;
          /*  background-color: #ddd;*/
        }
        .item_table tbody tr:last-child td:last-child{
            text-align: right;
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // Auto-print on page load
            setTimeout(function() {
                window.print();
            }, 500);

            // Manual print button handler
            $("#print-button").on("click", function() {
                window.print();
            });
        });
    </script>
</head>

<body style="width: 100%; max-width: 1000px; margin: 0 auto;">
    <!-- Action Buttons -->
    <div class="action-buttons">
        <button id="print-button">🖨️ Print Road Challan</button>
        <a href="{{ route('admin.challan.index') }}" id="back-button">← Back to List</a>
    </div>

    <table cellspacing="0" cellpadding="0" style="font-family: 'Roboto' !important; width: 21cm; height: 30.5cm; padding: 25px 10px; padding-bottom: 10px; border: solid 1px black; margin: 0 auto; color: black;">
        <tbody>
            <tr>
                <td style="vertical-align: top; text-align: center; padding-bottom: 20px;">
                    <p style="margin: 0; font-size: 35px; font-weight: 600;">Road Challan</p>
                    <h1 style="font-size: 60px; font-weight: bold; margin: 0; margin-bottom: 5px;">Soma Agro Poultry Farm</h1>
                    <p style="font-size: 25px; font-weight: normal; margin: 0;">Patna, Khemasuli, Kharagpur(L), D.T: Paschim Medinipur, PIN: 721513</p>
                </td>
            </tr>
            <tr>
                <td style="vertical-align: top; border: solid 1px black; border-bottom: none;">
                    <table cellspacing="0" cellpadding="0" style="width: 100%;">
                        <tbody>
                            <tr>
                                <td style="width: 50%; font-size:23px; line-height: 40px; font-weight: normal; padding: 8px 12px; border-right: solid 1px black;">
                                    To<br />
                                    <p style="margin: 0; margin-bottom: 2px; font-size: 23px; font-weight: bold; font-style: italic;">{{ $name }}</p>
                                    {{ $address }}
                                </td>
                                <td style="width: 50%; font-size: 23px; line-height: 40px; font-weight: normal; padding: 8px 12px;">
                                    <b>Invoice:</b>  {{ $challan_no }}<br />
                                    <b>Payment Date:</b> {{ date('d-m-Y', strtotime($created_at)) }}<br />
                                    <b>Truck No:</b> {{ $vehchile_no }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </td>
            </tr>
            <tr>
                <td style="vertical-align: top;">
                    <table cellspacing="0" cellpadding="0" class="item_table">
                        <thead>
                            <tr>
                                <th>Sl.No</th>
                                <th>Product</th>
                                <th>Box</th>
                                <th>Weight</th>
                              
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($valchal as $val)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                               
                                <td>{{ $val->sales_item ?? '' }}</td>
                                <td>{{ $val->cartun_box ?? '' }}</td>
                                <td>{{ $val->wieght ?? '' }}</td>
                            </tr>
                            @endforeach
                           
                        </tbody>
                    </table>
                </td>
            </tr>
          
            <tr>
                <td style="vertical-align: top;">
                    <table cellspacing="0" cellpadding="0" style="width: 100%; border: solid 1px black;">
                        <td style="width: 60%; padding: 10px; vertical-align: top;"> Remarks</td>
                        <td style="text-align: center; font-size: 17px; font-weight: normal; line-height: 24px; width: 40%; border-left: solid 1px black; padding: 5px;">
                            Authorised Signatory
                            <h4 style="font-size: 16px; font-weight: bold; margin: 0; margin-bottom: 90px;">For Soma Agro Poultry Farm</h4>
                        </td>
                    </table>
                </td>
            </tr>
        </tbody>

    </table>

</body>
</html>

