<?php
require_once 'controllers/Order.php';

$today = date("Y-m-d");
$tomorrow = new DateTime('tomorrow');
$manageObj = new Order();

if (isset($_GET['action']) && $_GET['action'] == "print" && !empty($_GET['date_travel'])) {
    // get value from ajax
    $date_travel = $_GET['date_travel'] != "" ? $_GET['date_travel'] : '0000-00-00';
    $search_boat = $_GET['search_boat'] != "" ? $_GET['search_boat'] : 'all';
    $search_status = $_GET['search_status'] != "" ? $_GET['search_status'] : 'all';
    $search_agent = $_GET['search_agent'] != "" ? $_GET['search_agent'] : 'all';
    $search_product = $_GET['search_product'] != "" ? $_GET['search_product'] : 'all';
    $search_island = $_GET['search_island'] != "" ? $_GET['search_island'] : 'all';
    $search_voucher_no = $_GET['search_voucher_no'] != "" ? $_GET['search_voucher_no'] : '';
    $refcode = $_GET['refcode'] != "" ? $_GET['refcode'] : '';
    # --- show list boats booking --- #
    $first_booking = array();
    $first_prod = array();
    $first_cus = array();
    $first_program = array();
    $first_ext = array();
    $first_bomanage = array();
    $first_bpr = array();
    $first_bo = [];
    $first_trans = [];
    $bookings = $manageObj->showlistboats('list', 0, $date_travel, $search_boat, 'all', $search_status, $search_agent, $search_island, $search_product, $search_voucher_no, $refcode, '');
    # --- Check products --- #
    if (!empty($bookings)) {
        foreach ($bookings as $booking) {
            # --- get value Programe --- #
            if (in_array($booking['product_id'], $first_prod) == false) {
                $first_prod[] = $booking['product_id'];
                $programe_id[] = !empty($booking['product_id']) ? $booking['product_id'] : 0;
                $programe_name[] = !empty($booking['product_name']) ? $booking['product_name'] : '';
                $programe_type[] = !empty($booking['pg_type_name']) ? $booking['pg_type_name'] : '';
                $programe_pier[] = !empty($booking['pier_name']) ? $booking['pier_name'] : '';
            }
            # --- get value booking --- #
            if (in_array($booking['id'], $first_booking) == false) {
                $first_booking[] = $booking['id'];
                $bo_id[] = !empty($booking['id']) ? $booking['id'] : 0;
                $status_by_name[$booking['id']] = !empty($booking['status_by']) ? $booking['stabyFname'] . ' ' . $booking['stabyLname'] : '';
                $status[$booking['id']] = '<span class="badge badge-pill ' . $booking['booksta_class'] . ' text-capitalized"> ' . $booking['booksta_name'] . ' </span>';
                // $category_name[$booking['id']] = !empty($booking['category_name']) ? $booking['category_name'] : '';
                // $adult[$booking['id']] = !empty($booking['bpr_adult']) ? $booking['bpr_adult'] : 0;
                // $child[$booking['id']] = !empty($booking['bpr_child']) ? $booking['bpr_child'] : 0;
                // $infant[$booking['id']] = !empty($booking['bpr_infant']) ? $booking['bpr_infant'] : 0;
                // $foc[$booking['id']] = !empty($booking['bpr_foc']) ? $booking['bpr_foc'] : 0;
                $cate_transfer[$booking['id']] = !empty($booking['category_transfer']) ? $booking['category_transfer'] : 0;
                $hotel_name[$booking['id']] = !empty($booking['pickup_name']) ? $booking['pickup_name'] : '';
                $zone_pickup[$booking['id']] = !empty($booking['zonep_name']) ? ' (' . $booking['zonep_name'] . ')' : '';
                $dropoff_name[$booking['id']] = !empty($booking['dropoff_name']) ? $booking['dropoff_name'] : '';
                $zone_dropoff[$booking['id']] = !empty($booking['zoned_name']) ? ' (' . $booking['zoned_name'] . ')' : '';
                $room_no[$booking['id']] = !empty($booking['room_no']) ? $booking['room_no'] : '';
                $start_pickup[$booking['id']] = !empty($booking['start_pickup']) && $booking['start_pickup'] != '00:00' ? $booking['start_pickup'] : '00:00';
                $outside[$booking['id']] = !empty($booking['outside']) ? $booking['outside'] : '';
                $outside_dropoff[$booking['id']] = !empty($booking['outside_dropoff']) ? $booking['outside_dropoff'] : '';
                $pickup_type[$booking['id']] = !empty($booking['pickup_type']) ? $booking['pickup_type'] : 0;
                $sender[$booking['id']] = !empty($booking['sender']) ? $booking['sender'] : '';
                $note[$booking['id']] = !empty($booking['bp_note']) ? $booking['bp_note'] : '';
                $bp_id[$booking['id']] = !empty($booking['bp_id']) ? $booking['bp_id'] : 0;
                $cot[$booking['id']] = !empty($booking['total_paid']) ? $booking['total_paid'] : 0;
                $book_full[$booking['id']] = !empty($booking['book_full']) ? $booking['book_full'] : '';
                $voucher_no[$booking['id']] = !empty(!empty($booking['voucher_no_agent'])) ? $booking['voucher_no_agent'] : '';
                $travel_date[$booking['id']] = !empty(!empty($booking['travel_date'])) ? $booking['travel_date'] : '0000-00-00';
                $product_name[$booking['id']] = !empty(!empty($booking['product_name'])) ? $booking['product_name'] : '';
                $agent_name[$booking['id']] = !empty($booking['comp_name']) ? $booking['comp_name'] : '';
                $mange_id[$booking['id']] = !empty($booking['mange_id']) ? $booking['mange_id'] : 0;
                $bo_mange_id[$booking['id']] = !empty($booking['boman_id']) ? $booking['boman_id'] : 0;
                $boat_id[$booking['id']] = !empty($booking['boat_id']) ? $booking['boat_id'] : '';
                $boat_name[$booking['id']] = !empty($booking['boat_name']) ? $booking['boat_name'] : '';
                $color_id[$booking['id']] = !empty($booking['color_id']) ? $booking['color_id'] : '';
                $language[$booking['id']] = !empty(!empty($booking['lang_name'])) ? $booking['lang_name'] : '';
                $darken[$booking['id']] = !empty($booking['island_darken']) ? $booking['island_darken'] : '';
                # --- array programe --- #
                $check_mange[$booking['product_id']][] = !empty($booking['mange_id']) ? $booking['mange_id'] : 0;
                $prod_adult[$booking['product_id']][] = !empty($booking['bpr_adult']) && $booking['mange_id'] == 0 ? $booking['bpr_adult'] : 0;
                $prod_child[$booking['product_id']][] = !empty($booking['bpr_child']) && $booking['mange_id'] == 0 ? $booking['bpr_child'] : 0;
                $prod_infant[$booking['product_id']][] = !empty($booking['bpr_infant']) && $booking['mange_id'] == 0 ? $booking['bpr_infant'] : 0;
                $prod_foc[$booking['product_id']][] = !empty($booking['bpr_foc']) && $booking['mange_id'] == 0 ? $booking['bpr_foc'] : 0;
            }
            # --- get value customer --- #
            if (in_array($booking['cus_id'], $first_cus) == false) {
                $first_cus[] = $booking['cus_id'];
                $cus_id[$booking['id']][] = !empty($booking['cus_id']) ? $booking['cus_id'] : 0;
                $cus_name[$booking['id']][] = !empty($booking['cus_name']) ? $booking['cus_name'] : '';
                $passport[$booking['id']][] = !empty($booking['id_card']) ? $booking['id_card'] : '';
                $birth_date[$booking['id']][] = !empty($booking['birth_date']) && $booking['birth_date'] != '0000-00-00' ? date('j F Y', strtotime($booking['birth_date'])) : '';
                $nation_name[$booking['id']][] = !empty($booking['nation_name']) ? $booking['nation_name'] : '';
            }

            if (in_array($booking['id'], $first_bo) == false) {
                $first_bo[] = $booking['id'];
                $book['id'][$booking['mange_id']][] = !empty($booking['id']) ? $booking['id'] : 0;
                $book['voucher'][$booking['mange_id']][] = !empty($booking['voucher_no_agent']) ? $booking['voucher_no_agent'] : '';
                $book['book_full'][$booking['mange_id']][] = !empty($booking['book_full']) ? $booking['book_full'] : '';
                $book['sender'][$booking['mange_id']][] = !empty($booking['sender']) ? $booking['sender'] : '';
                $book['start_pickup'][$booking['mange_id']][] = !empty($booking['start_pickup']) ? date('H:i', strtotime($booking['start_pickup'])) : '';
                $book['end_pickup'][$booking['mange_id']][] = !empty($booking['end_pickup']) ? date('H:i', strtotime($booking['end_pickup'])) : '';
                $book['hotel'][$booking['mange_id']][] = !empty($booking['pickup_name']) ? $booking['pickup_name'] : '';
                $book['room_no'][$booking['mange_id']][] = !empty($booking['room_no']) ? $booking['room_no'] : '';
                $book['cus_name'][$booking['mange_id']][] = !empty($booking['cus_name']) ? $booking['cus_name'] : '';
                $book['telephone'][$booking['mange_id']][] = !empty($booking['telephone']) ? $booking['telephone'] : '';
                $book['comp_name'][$booking['mange_id']][] = !empty($booking['comp_name']) ? $booking['comp_name'] : '';
                $book['nation_name'][$booking['mange_id']][] = !empty($booking['nation_name']) ? ' (' . $booking['nation_name'] . ')' : '';
                // $book['adult'][$booking['mange_id']][] = !empty($booking['bpr_adult']) ? $booking['bpr_adult'] : 0;
                // $book['child'][$booking['mange_id']][] = !empty($booking['bpr_child']) ? $booking['bpr_child'] : 0;
                // $book['infant'][$booking['mange_id']][] = !empty($booking['bpr_infant']) ? $booking['bpr_infant'] : 0;
                // $book['foc'][$booking['mange_id']][] = !empty($booking['bpr_foc']) ? $booking['bpr_foc'] : 0;
                // $book['rate_adult'][$booking['mange_id']][] = !empty($booking['rate_adult']) ? $booking['rate_adult'] : 0;
                // $book['rate_child'][$booking['mange_id']][] = !empty($booking['rate_child']) ? $booking['rate_child'] : 0;
                // $book['rate_infant'][$booking['mange_id']][] = !empty($booking['rate_infant']) ? $booking['rate_infant'] : 0;
                // $book['rate_private'][$booking['mange_id']][] = !empty($booking['rate_private']) ? $booking['rate_private'] : 0;
                $book['discount'][$booking['mange_id']][] = !empty(!empty($booking['bp_discount'])) ? $booking['bp_discount'] : 0;
                $book['note'][$booking['mange_id']][] = !empty($booking['bp_note']) ? $booking['bp_note'] : '';
                $book['cot'][$booking['mange_id']][] = !empty($booking['total_paid']) ? $booking['total_paid'] : 0;
                $book['total'][$booking['mange_id']][] = $booking['booktye_id'] == 1 ? ($booking['bpr_adult'] * $booking['rate_adult']) + ($booking['bpr_child'] * $booking['rate_child']) + ($booking['rate_infant'] * $booking['rate_infant']) : $booking['rate_private'];
                $book['bo_mange_id'][$booking['mange_id']][] = !empty($booking['boman_id']) ? $booking['boman_id'] : 0;
            }
            # --- get value booking rates --- #
            if ((in_array($booking['bpr_id'], $first_bpr) == false) && !empty($booking['bpr_id'])) {
                $first_bpr[] = $booking['bpr_id'];
                $bpr_id[$booking['id']][] = !empty($booking['bpr_id']) ? $booking['bpr_id'] : 0;
                $category_id[$booking['id']][] = !empty($booking['category_id']) ? $booking['category_id'] : 0;
                $category_name[$booking['id']][] = !empty($booking['category_name']) ? $booking['category_name'] : 0;
                $category_cus[$booking['id']][] = !empty($booking['category_cus']) ? $booking['category_cus'] : 0;
                $adult[$booking['id']][] = !empty($booking['bpr_adult']) ? $booking['bpr_adult'] : 0;
                $child[$booking['id']][] = !empty($booking['bpr_child']) ? $booking['bpr_child'] : 0;
                $infant[$booking['id']][] = !empty($booking['bpr_infant']) ? $booking['bpr_infant'] : 0;
                $foc[$booking['id']][] = !empty($booking['bpr_foc']) ? $booking['bpr_foc'] : 0;
            }
            # --- get value booking extra chang --- #
            if ((in_array($booking['bec_id'], $first_ext) == false) && !empty($booking['bec_id'])) {
                $first_ext[] = $booking['bec_id'];
                $bec_id[$booking['id']][] = !empty($booking['bec_id']) ? $booking['bec_id'] : 0;
                $bec_name[$booking['id']][] = !empty($booking['bec_name']) ? $booking['bec_name'] : $booking['extra_name'];
                $bec_type[$booking['id']][] = !empty($booking['bec_type']) ? $booking['bec_type'] : 0;
                $bec_adult[$booking['id']][] = !empty($booking['bec_adult']) ? $booking['bec_adult'] : 0;
                $bec_child[$booking['id']][] = !empty($booking['bec_child']) ? $booking['bec_child'] : 0;
                $bec_infant[$booking['id']][] = !empty($booking['bec_infant']) ? $booking['bec_infant'] : 0;
                $bec_privates[$booking['id']][] = !empty($booking['bec_privates']) ? $booking['bec_privates'] : 0;
                $bec_rate_adult[$booking['id']][] = !empty($booking['bec_rate_adult']) ? $booking['bec_rate_adult'] : 0;
                $bec_rate_child[$booking['id']][] = !empty($booking['bec_rate_child']) ? $booking['bec_rate_child'] : 0;
                $bec_rate_infant[$booking['id']][] = !empty($booking['bec_rate_infant']) ? $booking['bec_rate_infant'] : 0;
                $bec_rate_private[$booking['id']][] = !empty($booking['bec_rate_private']) ? $booking['bec_rate_private'] : 0;
                $bec_rate_total[$booking['id']][] = $booking['bec_type'] > 0 ? $booking['bec_type'] == 1 ? (($booking['bec_adult'] * $booking['bec_rate_adult']) + ($booking['bec_child'] * $booking['bec_rate_child']) + ($booking['bec_infant'] * $booking['bec_rate_infant'])) : ($booking['bec_privates'] * $booking['bec_rate_private']) : 0;
            }

            if (in_array($booking['bomanage_id'], $first_bomanage) == false && $booking['category_transfer'] > 0) {
                $first_managet[] = $booking['bomanage_id'];
                $retrun_t = !empty($booking['pickup']) ? 1 : 2;
                $managet['bomanage_id'][$booking['id']][$retrun_t] = !empty($booking['bomanage_id']) ? $booking['bomanage_id'] : 0;
                $managet['id'][$booking['id']][$retrun_t] = !empty($booking['manget_id']) ? $booking['manget_id'] : 0;
                $managet['car'][$booking['id']][$retrun_t] = !empty($booking['car_name']) ? $booking['car_name'] : '';
                $managet['driver'][$booking['id']][$retrun_t] = !empty($booking['driver_name']) ? $booking['driver_name'] : '';
                $managet['pickup'][$booking['id']][] = !empty($booking['pickup']) ? $booking['pickup'] : 0;
                $managet['dropoff'][$booking['id']][] = !empty($booking['dropoff']) ? $booking['dropoff'] : 0;
            }
        }
    }
    # --- show list boats manage --- #
    $first_manage = array();
    $manages = $manageObj->show_manage_boat($date_travel, $search_boat);
    if (!empty($manages)) {
        foreach ($manages as $manage) {
            if (in_array($manage['id'], $first_manage) == false) {
                $first_manage[] = $manage['id'];
                $mange['id'][] = !empty($manage['id']) ? $manage['id'] : 0;
                $mange['color_id'][] = !empty($manage['color_id']) ? $manage['color_id'] : 0;
                $mange['color_name'][] = !empty($manage['color_name_th']) ? $manage['color_name_th'] : '';
                $mange['text_color'][] = !empty($manage['text_color']) ? $manage['text_color'] : '';
                $mange['color_hex'][] = !empty($manage['color_hex']) ? $manage['color_hex'] : '';
                $mange['time'][] = !empty($manage['time']) ? date('H:i', strtotime($manage['time'])) : '00:00';
                $mange['boat_id'][] = !empty($manage['boat_id']) ? $manage['boat_id'] : 0;
                $mange['boat_name'][] = !empty($manage['boat_id']) ? !empty($manage['boat_name']) ? $manage['boat_name'] : '' : $manage['outside_boat'];
                $mange['counter'][] = !empty($manage['counter']) ? $manage['counter'] : '';
                $mange['guide_id'][] = !empty($manage['guide_id']) ? $manage['guide_id'] : 0;
                $mange['guide_name'][] = !empty($manage['guide_id']) ? $manage['guide_name'] : '';
                $mange['captain_id'][] = !empty($manage['captain_id']) ? $manage['captain_id'] : 0;
                $mange['captain_name'][] = !empty($manage['captain_id']) ?  $manage['captain_name'] : '';
                $mange['crewf_id'][] = !empty($manage['crewf_id']) ? $manage['crewf_id'] : 0;
                $mange['crews_id'][] = !empty($manage['crews_id']) ? $manage['crews_id'] : 0;
                $mange['crewf_name'][] = !empty($manage['crewf_id']) ? $manage['crewf_name'] : '';
                $mange['crews_name'][] = !empty($manage['crews_id']) ? $manage['crews_name'] : '';
                $mange['pier_name'][] = !empty($manage['pier_name']) ? $manage['pier_name'] : '';
                $mange['note'][] = !empty($manage['note']) ? $manage['note'] : '';
                $mange['outside_boat'][] = !empty($manage['outside_boat']) ? $manage['outside_boat'] : '';
                $mange['guide'][] = !empty($manage['guide']) ? $manage['guide'] : '';
            }
        }

        # --- build print data (rendered & paginated by JS below) --- #
        $print_boats = [];
        if (!empty($mange['id'])) {
            for ($i = 0; $i < count($mange['id']); $i++) {
                $mid = $mange['id'][$i];
                $rows = [];
                $sum = ['adult' => 0, 'child' => 0, 'infant' => 0, 'foc' => 0];
                if (!empty($book['id'][$mid])) {
                    foreach ($book['id'][$mid] as $a => $id) {
                        $row_adult = array_sum($adult[$id] ?? []);
                        $row_child = array_sum($child[$id] ?? []);
                        $row_infant = array_sum($infant[$id] ?? []);
                        $row_foc = array_sum($foc[$id] ?? []);
                        $sum['adult'] += $row_adult;
                        $sum['child'] += $row_child;
                        $sum['infant'] += $row_infant;
                        $sum['foc'] += $row_foc;

                        $start = $book['start_pickup'][$mid][$a] ?? '';
                        $end = $book['end_pickup'][$mid][$a] ?? '';
                        $time = ($start !== '' && $start !== '00:00') ? $start . (($end !== '' && $end !== '00:00') ? ' - ' . $end : '') : '';

                        $extras = !empty($bec_name[$id]) ? implode(' : ', $bec_name[$id]) : '';
                        $bo_note = $book['note'][$mid][$a] ?? '';
                        $remark = $extras . ($bo_note !== '' ? ($extras !== '' ? ' / ' : '') . $bo_note : '');

                        $cot_value = $book['cot'][$mid][$a] ?? 0;

                        $rows[] = [
                            'time'     => $time,
                            'car'      => $managet['car'][$id][1] ?? '',
                            'driver'   => $managet['driver'][$id][1] ?? '',
                            'hotel'    => (($pickup_type[$id] ?? 0) == 1) ? (!empty($hotel_name[$id]) ? $hotel_name[$id] : ($outside[$id] ?? '')) : 'เดินทางมาเอง',
                            'zone'     => trim($zone_pickup[$id] ?? '', ' ()'),
                            'guest'    => $book['cus_name'][$mid][$a] ?? '',
                            'phone'    => $book['telephone'][$mid][$a] ?? '',
                            'nation'   => trim($book['nation_name'][$mid][$a] ?? '', ' ()'),
                            'voucher'  => !empty($book['voucher'][$mid][$a]) ? $book['voucher'][$mid][$a] : ($book['book_full'][$mid][$a] ?? ''),
                            'agent'    => $book['comp_name'][$mid][$a] ?? '',
                            'program'  => $product_name[$id] ?? '',
                            'category' => !empty($category_name[$id]) ? implode(', ', $category_name[$id]) : '',
                            'language' => $language[$id] ?? '',
                            'adult'    => $row_adult,
                            'child'    => $row_child,
                            'infant'   => $row_infant,
                            'foc'      => $row_foc,
                            'cot'      => $cot_value > 0 ? number_format($cot_value) : '',
                            'remark'   => $remark,
                        ];
                    }
                }
                $first_bo_id = $book['id'][$mid][0] ?? 0;
                $print_boats[] = [
                    'name'       => $mange['boat_name'][$i],
                    'guide'      => $mange['guide_name'][$i],
                    'counter'    => $mange['counter'][$i],
                    'color_name' => $mange['color_name'][$i],
                    'color_hex'  => $mange['color_hex'][$i],
                    'text_color' => $mange['text_color'][$i],
                    'darken'     => $darken[$first_bo_id] ?? '',
                    'note'       => $mange['note'][$i],
                    'sum'        => $sum,
                    'rows'       => $rows,
                ];
            }
        }
        $print_date_text = date('j F Y', strtotime($date_travel));
?>
        <!-- CSS: A4 portrait boat sheet (prefix: order__print) -->
        <style>
            .order__print-pages { font-family: "Noto Sans Thai", "Prompt", Tahoma, sans-serif; color: #111827; }
            .order__print-pages * { box-sizing: border-box; -webkit-print-color-adjust: exact; print-color-adjust: exact; color-adjust: exact; }
            /* 741px = A4 width (210mm) minus 7mm margins each side at 96dpi */
            .order__print-page { width: 741px; margin: 16px auto; background: #fff; box-shadow: 0 0 0 1px #dfe7f1, 0 10px 30px rgba(31, 54, 83, .08); padding: 0; }
            .order__print-measure { position: absolute; left: -20000px; top: 0; visibility: hidden; pointer-events: none; }
            .order__print-measure .order__print-page { margin: 0; box-shadow: none; }

            .order__print-header { border: 1px solid #94a3b8; border-radius: 6px; padding: 7px 9px; margin-bottom: 7px; }
            .order__print-title-row { display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; border-bottom: 1px solid #cbd5e1; padding-bottom: 5px; margin-bottom: 5px; }
            .order__print-brand { display: flex; align-items: center; gap: 9px; }
            .order__print-brand img { height: 34px; }
            .order__print-title { font-weight: 800; font-size: 16.5px; line-height: 1.2; }
            .order__print-title b { color: #df3945; }
            .order__print-sub { font-weight: 600; font-size: 10px; color: #334155; margin-top: 2px; line-height: 1.3; }
            .order__print-page-info { text-align: right; min-width: 150px; }
            .order__print-page-no { font-weight: 800; font-size: 13px; white-space: nowrap; }
            .order__print-page-boat { font-weight: 700; font-size: 10.5px; color: #334155; white-space: nowrap; }
            .order__print-generated { margin-top: 2px; font-weight: 700; font-size: 10px; color: #334155; white-space: nowrap; }
            .order__print-meta { display: grid; grid-template-columns: 1.1fr 1.2fr 1fr .9fr; gap: 4px 8px; font-size: 11px; font-weight: 600; align-items: center; }
            .order__print-meta b { font-weight: 800; }
            .order__print-color { display: inline-block; padding: 1px 8px; border-radius: 99px; border: 1px solid #94a3b8; font-weight: 800; }

            .order__print-kpi { display: grid; grid-template-columns: repeat(6, 1fr); gap: 5px; margin-bottom: 7px; }
            .order__print-kpi div { border: 1px solid #cbd5e1; border-top: 4px solid #1f5fbf; border-radius: 5px; padding: 4px 6px; font-size: 10px; font-weight: 700; line-height: 1.25; }
            .order__print-kpi div:nth-child(1) { border-top-color: #f47b35; background: #fff7ed; }
            .order__print-kpi div:nth-child(2) { border-top-color: #df3945; background: #fff1f2; }
            .order__print-kpi div:nth-child(3) { border-top-color: #10a66a; background: #eaf8f1; }
            .order__print-kpi div:nth-child(4) { border-top-color: #1f5fbf; background: #eef5ff; }
            .order__print-kpi div:nth-child(5) { border-top-color: #7457c6; background: #f4f0ff; }
            .order__print-kpi div:nth-child(6) { border-top-color: #65758b; background: #f8fafc; }
            .order__print-kpi strong { display: block; font-size: 16.5px; line-height: 1.15; }

            .order__print-table { width: 100%; border-collapse: collapse; table-layout: fixed; }
            .order__print-table th { background: #111827; color: #fff; border: 1px solid #334155; padding: 5px 4px; font-size: 10.4px; line-height: 1.22; text-align: left; font-weight: 700; }
            .order__print-table td { border: 1px solid #cbd5e1; padding: 5px 4px; font-size: 11px; line-height: 1.3; vertical-align: top; color: #111827; word-wrap: break-word; overflow-wrap: anywhere; }
            .order__print-table tr { break-inside: avoid; page-break-inside: avoid; }
            .order__print-table tbody tr:nth-child(even) td { background: #f8fafc; }
            .order__print-table th:nth-child(1), .order__print-table td:nth-child(1) { width: 4%; text-align: center; }
            .order__print-table th:nth-child(2), .order__print-table td:nth-child(2) { width: 8%; }
            .order__print-table th:nth-child(3), .order__print-table td:nth-child(3) { width: 10%; }
            .order__print-table th:nth-child(4), .order__print-table td:nth-child(4) { width: 16%; }
            .order__print-table th:nth-child(5), .order__print-table td:nth-child(5) { width: 16%; }
            .order__print-table th:nth-child(6), .order__print-table td:nth-child(6) { width: 12%; }
            .order__print-table th:nth-child(7), .order__print-table td:nth-child(7) { width: 13%; }
            .order__print-table th:nth-child(8), .order__print-table td:nth-child(8) { width: 7%; text-align: center; }
            .order__print-table th:nth-child(9), .order__print-table td:nth-child(9) { width: 14%; }
            .order__print-table th small { font-weight: 600; font-size: 8.8px; }

            .order__print-seq { font-weight: 800; font-size: 12px; }
            .order__print-time { font-weight: 800; font-size: 11.3px; color: #df3945; }
            .order__print-strong { font-weight: 800; font-size: 11.5px; line-height: 1.25; }
            .order__print-small { font-size: 9.7px; color: #334155; font-weight: 600; line-height: 1.28; }
            .order__print-ref { font-weight: 800; color: #1f5fbf; }
            .order__print-lang { display: inline-block; margin-top: 2px; font-size: 9.2px; font-weight: 800; color: #9a3412; background: #ffedd5; border-radius: 99px; padding: 0 6px; }
            .order__print-pax { font-weight: 800; font-size: 13px; }
            .order__print-cot { font-weight: 800; color: #df3945; }
            .order__print-remark { font-size: 10.2px; font-weight: 700; color: #1f5fbf; line-height: 1.3; }
            .order__print-empty { text-align: center; color: #65758b; font-weight: 700; padding: 14px !important; }

            .order__print-boat-remark { border: 1px solid #94a3b8; padding: 6px 8px; font-size: 11px; line-height: 1.35; break-inside: avoid; page-break-inside: avoid; }
            .order__print-table + .order__print-boat-remark { border-top: 0; }
            .order__print-boat-total { margin-top: 4px; font-weight: 800; }
            .order__print-boat-total b { color: #df3945; }
            .order__print-footer { margin-top: 6px; display: flex; justify-content: space-between; gap: 8px; font-size: 9.3px; font-weight: 700; color: #334155; border-top: 1px solid #94a3b8; padding-top: 4px; break-inside: avoid; page-break-inside: avoid; }

            @media print {
                /* Bootstrap print sets body min-width:992px → browser shrinks the page ~75% and leaves blank space; reset to paper width */
                html, body { margin: 0 !important; padding: 0 !important; background: #fff !important; min-width: 0 !important; width: auto !important; }
                .order__print-page { width: 100%; max-width: 100%; margin: 0; box-shadow: none; overflow: hidden; break-before: auto; page-break-before: auto; break-after: auto; page-break-after: auto; }
                /* exactly one forced break between pages (avoids blank sheets) */
                .order__print-page:not(:last-child) { break-after: page; page-break-after: always; }
            }
        </style>

        <div class="order__print-pages" id="order-print-pages"></div>
        <input type="hidden" id="name_img" name="name_img" value="<?php echo htmlspecialchars('ใบจัดเรือ - ' . $print_date_text, ENT_QUOTES, 'UTF-8'); ?>">

        <!-- JS: paginate by measured height so every page keeps the header + page number -->
        <script>
            window.orderBoatPrint = (function() {
                const BOATS = <?php echo json_encode($print_boats, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
                const DATE_TEXT = <?php echo json_encode($print_date_text, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
                const COMPANY = 'บริษัท บลู แพลนเน็ต ฮอลิเดย์ จํากัด • 124/343 หมู่ที่ 5 ตำบลรัษฎา อําเภอเมือง จังหวัดภูเก็ต 83000';
                const LOGO = 'app-assets/images/logo/logo-500.png';
                // Usable A4 height (297mm - 2x7mm ≈ 1069px) minus a safety buffer for browser print engines
                const MAX_PAGE_PX = 1000;
                let generatedAt = '';

                const esc = (v) => String(v ?? '').replace(/[&<>'"]/g, (s) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#39;', '"': '&quot;' }[s]));
                // Only allow hex / plain color names inside inline style
                const safeColor = (v, addHash) => {
                    const c = String(v ?? '').trim();
                    if (/^#?[0-9a-f]{3,8}$/i.test(c)) return (c[0] === '#' ? c : (addHash ? '#' + c : c));
                    if (/^[a-z]+$/i.test(c)) return c;
                    return '';
                };

                function formatGeneratedAt(date) {
                    try {
                        const p = new Intl.DateTimeFormat('th-TH-u-ca-buddhist-nu-latn', {
                            timeZone: 'Asia/Bangkok', day: '2-digit', month: '2-digit', year: 'numeric',
                            hour: '2-digit', minute: '2-digit', hourCycle: 'h23'
                        }).formatToParts(date).reduce((acc, x) => { acc[x.type] = x.value; return acc; }, {});
                        return `${p.day}/${p.month}/${p.year} ${p.hour}:${p.minute} น.`;
                    } catch (e) {
                        const pad = (n) => String(n).padStart(2, '0');
                        return `${pad(date.getDate())}/${pad(date.getMonth() + 1)}/${date.getFullYear() + 543} ${pad(date.getHours())}:${pad(date.getMinutes())} น.`;
                    }
                }

                function headerHTML(boat, info) {
                    const bg = safeColor(boat.color_hex, true);
                    const fg = safeColor(boat.text_color, false);
                    const colorStyle = (bg ? `background:${bg};` : '') + (fg ? `color:${fg};` : '');
                    return `<div class="order__print-header">
                        <div class="order__print-title-row">
                            <div class="order__print-brand">
                                <img src="${LOGO}" alt="">
                                <div>
                                    <div class="order__print-title">ใบจัดเรือ • <b>${esc(boat.name)}</b></div>
                                    <div class="order__print-sub">${COMPANY}</div>
                                </div>
                            </div>
                            <div class="order__print-page-info">
                                <div class="order__print-page-no">หน้า ${info.page} / ${info.total}</div>
                                <div class="order__print-page-boat">เรือลำนี้ หน้า ${info.boatPage} / ${info.boatTotal}</div>
                                <div class="order__print-generated">พิมพ์เมื่อ ${esc(generatedAt)}</div>
                            </div>
                        </div>
                        <div class="order__print-meta">
                            <span><b>วันที่:</b> ${esc(DATE_TEXT)}</span>
                            <span><b>ไกด์:</b> ${esc(boat.guide) || '-'}</span>
                            <span><b>เคาน์เตอร์:</b> ${esc(boat.counter) || '-'}</span>
                            <span><b>สี:</b> <span class="order__print-color" style="${colorStyle}">${esc(boat.color_name) || '-'}</span></span>
                        </div>
                    </div>`;
                }

                function kpiHTML(boat) {
                    const s = boat.sum;
                    const total = s.adult + s.child + s.infant + s.foc;
                    return `<div class="order__print-kpi">
                        <div>Booking<strong>${boat.rows.length}</strong>รายการ</div>
                        <div>TOTAL<strong>${total}</strong>คน</div>
                        <div>Adult<strong>${s.adult}</strong>ผู้ใหญ่</div>
                        <div>Child<strong>${s.child}</strong>เด็ก</div>
                        <div>Infant<strong>${s.infant}</strong>ทารก</div>
                        <div>FOC<strong>${s.foc}</strong>ฟรี</div>
                    </div>`;
                }

                function rowHTML(r) {
                    const programSub = r.category ? `<div class="order__print-small">(${esc(r.category)})</div>` : '';
                    const lang = r.language ? `<span class="order__print-lang">${esc(r.language)}</span>` : '';
                    const cot = r.cot ? `<div class="order__print-cot">COT ${esc(r.cot)}</div>` : '';
                    const remark = r.remark ? `<div class="order__print-remark">${esc(r.remark)}</div>` : '';
                    return `<tr>
                        <td><span class="order__print-seq">${r.seq}</span></td>
                        <td><span class="order__print-time">${esc(r.time)}</span></td>
                        <td><div class="order__print-strong">${esc(r.car)}</div><div class="order__print-small">${esc(r.driver)}</div></td>
                        <td><div class="order__print-strong">${esc(r.hotel)}</div>${r.zone ? `<div class="order__print-small">โซน: ${esc(r.zone)}</div>` : ''}</td>
                        <td><div class="order__print-strong">${esc(r.guest)}</div>${r.phone ? `<div class="order__print-small">${esc(r.phone)}</div>` : ''}${r.nation ? `<div class="order__print-small">${esc(r.nation)}</div>` : ''}</td>
                        <td><div class="order__print-ref">${esc(r.voucher)}</div><div class="order__print-small">${esc(r.agent)}</div></td>
                        <td><div>${esc(r.program)}</div>${programSub}${lang}</td>
                        <td><div class="order__print-pax">${r.adult + r.child + r.infant + r.foc}</div><div class="order__print-small">${r.adult}/${r.child}/${r.infant}/${r.foc}</div></td>
                        <td>${cot}${remark}</td>
                    </tr>`;
                }

                function boatRemarkHTML(boat) {
                    const s = boat.sum;
                    return `<div class="order__print-boat-remark">
                        <div><b>Remark :</b> ${esc(boat.note)}</div>
                        <div class="order__print-boat-total"><b>TOTAL ${s.adult + s.child + s.infant + s.foc}</b> | Adult : ${s.adult} &nbsp; Child : ${s.child} &nbsp; Infant : ${s.infant} &nbsp; FOC : ${s.foc}</div>
                    </div>`;
                }

                function pageHTML(boat, part, info) {
                    const th = safeColor(boat.darken, true);
                    const thStyle = th ? ` style="background:${th};"` : '';
                    const rows = part.rows.length ? part.rows.map(rowHTML).join('') : '<tr><td colspan="9" class="order__print-empty">ไม่มีรายการ booking</td></tr>';
                    // Continuation page holding only the boat remark → skip the empty table
                    const showTable = part.rows.length > 0 || boat.rows.length === 0;
                    return headerHTML(boat, info) +
                        (part.kpi ? kpiHTML(boat) : '') +
                        (showTable ? `<table class="order__print-table"><thead><tr${thStyle}>
                            <th>#</th><th>เวลารับ</th><th>รถ / Driver</th><th>โรงแรม / โซน</th><th>ลูกค้า / โทร</th>
                            <th>V/C / เอเยนต์</th><th>โปรแกรม / ภาษา</th><th>Pax<br><small>A/C/Inf/FOC</small></th><th>COT / Remark</th>
                        </tr></thead><tbody>${rows}</tbody></table>` : '') +
                        (part.remark ? boatRemarkHTML(boat) : '') +
                        `<div class="order__print-footer"><span>ใบจัดเรือ • ${esc(boat.name)} • ${esc(DATE_TEXT)} • หากกระดาษหลุดจากชุด ให้ดูชื่อเรือ / วันที่</span><span>หน้า ${info.page} / ${info.total}</span></div>`;
                }

                function measure(host, boat, part) {
                    host.innerHTML = '';
                    const sec = document.createElement('section');
                    sec.className = 'order__print-page';
                    sec.innerHTML = pageHTML(boat, part, { page: 88, total: 88, boatPage: 88, boatTotal: 88 });
                    host.appendChild(sec);
                    return sec.scrollHeight;
                }

                // Greedy pagination: whole bookings move to the next page, text never shrinks
                function paginateBoat(host, boat) {
                    const items = boat.rows.map((row, idx) => ({ type: 'row', row: Object.assign({ seq: idx + 1 }, row) }));
                    items.push({ type: 'remark' });
                    const parts = [];
                    let current = [];
                    const toPart = (list, isFirst) => ({
                        kpi: isFirst,
                        rows: list.filter((x) => x.type === 'row').map((x) => x.row),
                        remark: list.some((x) => x.type === 'remark')
                    });
                    items.forEach((item) => {
                        const candidate = current.concat(item);
                        if (current.length && measure(host, boat, toPart(candidate, parts.length === 0)) > MAX_PAGE_PX) {
                            parts.push(toPart(current, parts.length === 0));
                            current = [item];
                        } else {
                            current = candidate;
                        }
                    });
                    if (current.length) parts.push(toPart(current, parts.length === 0));
                    return parts;
                }

                function build() {
                    generatedAt = formatGeneratedAt(new Date());
                    const container = document.getElementById('order-print-pages');
                    if (!container) return 0;
                    const host = document.createElement('div');
                    host.className = 'order__print-pages order__print-measure';
                    document.body.appendChild(host);

                    const plan = BOATS.map((boat) => ({ boat, parts: paginateBoat(host, boat) }));
                    host.remove();

                    const total = plan.reduce((n, p) => n + p.parts.length, 0);
                    let page = 0;
                    container.innerHTML = '';
                    plan.forEach(({ boat, parts }) => {
                        parts.forEach((part, idx) => {
                            page++;
                            const sec = document.createElement('section');
                            sec.className = 'order__print-page';
                            sec.innerHTML = pageHTML(boat, part, { page, total, boatPage: idx + 1, boatTotal: parts.length });
                            container.appendChild(sec);
                        });
                    });
                    return total;
                }

                // Load every font weight used before measuring; fonts.ready alone resolves
                // before not-yet-requested weights are fetched, which skews the page split
                function ready() {
                    if (!document.fonts || !document.fonts.load) return Promise.resolve();
                    const sample = 'ใบจัดเรือ Booking 0123';
                    const loads = ['400', '600', '700', '800'].map((w) => document.fonts.load(`${w} 11px "Noto Sans Thai"`, sample));
                    const timeout = new Promise((resolve) => setTimeout(resolve, 4000));
                    return Promise.race([Promise.all(loads).catch(() => {}), timeout]).then(() => document.fonts.ready);
                }

                // Rebuild on manual Ctrl+P so "printed at" time stays current
                window.addEventListener('beforeprint', build);
                return { build, ready };
            })();
        </script>
    <?php
    }
} elseif (isset($_GET['action']) && $_GET['action'] == "check_in" && !empty($_GET['travel_date']) && !empty($_GET['manage_id'])) {
    // get value from ajax
    $manage_id = $_GET['manage_id'] != "" ? $_GET['manage_id'] : 0;
    $travel_date = $_GET['travel_date'] != "" ? $_GET['travel_date'] : '0000-00-00';

    # --- show list boats booking --- #
    $first_booking = array();
    $first_cus = array();
    $first_program = array();
    $first_ext = array();
    $first_bomanage = array();
    $first_bo = [];
    $first_trans = [];
    $bookings = $manageObj->showlistboats('list', 0, $travel_date, 'all', 'all', 'all', 'all', 'all', 'all', '', '', '');
    if (!empty($bookings)) {
        foreach ($bookings as $booking) {
            if ($booking['mange_id'] == $manage_id) {
                if (in_array($booking['id'], $first_bo) == false) {
                    $first_bo[] = $booking['id'];
                    $book['id'][$booking['mange_id']][] = !empty($booking['id']) ? $booking['id'] : 0;
                    $book['check'][$booking['mange_id']][] = !empty($booking['check_id']) ? $booking['check_id'] : 0;
                    $book['voucher'][$booking['mange_id']][] = !empty($booking['voucher_no_agent']) ? $booking['voucher_no_agent'] : '';
                    $book['book_full'][$booking['mange_id']][] = !empty($booking['book_full']) ? $booking['book_full'] : '';
                    $book['sender'][$booking['mange_id']][] = !empty($booking['sender']) ? $booking['sender'] : '';
                    $book['start_pickup'][$booking['mange_id']][] = !empty($booking['start_pickup']) ? date('H:i', strtotime($booking['start_pickup'])) : '';
                    $book['end_pickup'][$booking['mange_id']][] = !empty($booking['end_pickup']) ? date('H:i', strtotime($booking['end_pickup'])) : '';
                    $book['hotel'][$booking['mange_id']][] = !empty($booking['pickup_name']) ? $booking['pickup_name'] : '';
                    $book['room_no'][$booking['mange_id']][] = !empty($booking['room_no']) ? $booking['room_no'] : '';
                    $book['cus_name'][$booking['mange_id']][] = !empty($booking['cus_name']) ? $booking['cus_name'] : '';
                    $book['telephone'][$booking['mange_id']][] = !empty($booking['telephone']) ? $booking['telephone'] : '';
                    $book['comp_name'][$booking['mange_id']][] = !empty($booking['comp_name']) ? $booking['comp_name'] : '';
                    $book['adult'][$booking['mange_id']][] = !empty($booking['bpr_adult']) ? $booking['bpr_adult'] : 0;
                    $book['child'][$booking['mange_id']][] = !empty($booking['bpr_child']) ? $booking['bpr_child'] : 0;
                    $book['infant'][$booking['mange_id']][] = !empty($booking['bpr_infant']) ? $booking['bpr_infant'] : 0;
                    $book['foc'][$booking['mange_id']][] = !empty($booking['bpr_foc']) ? $booking['bpr_foc'] : 0;
                    $book['rate_adult'][$booking['mange_id']][] = !empty($booking['rate_adult']) ? $booking['rate_adult'] : 0;
                    $book['rate_child'][$booking['mange_id']][] = !empty($booking['rate_child']) ? $booking['rate_child'] : 0;
                    $book['rate_infant'][$booking['mange_id']][] = !empty($booking['rate_infant']) ? $booking['rate_infant'] : 0;
                    $book['rate_private'][$booking['mange_id']][] = !empty($booking['rate_private']) ? $booking['rate_private'] : 0;
                    $book['discount'][$booking['mange_id']][] = !empty(!empty($booking['bp_discount'])) ? $booking['bp_discount'] : 0;
                    $book['note'][$booking['mange_id']][] = !empty($booking['bp_note']) ? $booking['bp_note'] : '';
                    $book['language'][$booking['mange_id']][] = !empty($booking['lang_name']) ? $booking['lang_name'] : '';
                    $book['cot'][$booking['mange_id']][] = !empty($booking['total_paid']) ? $booking['total_paid'] : 0;
                    $book['total'][$booking['mange_id']][] = $booking['booktye_id'] == 1 ? ($booking['bpr_adult'] * $booking['rate_adult']) + ($booking['bpr_child'] * $booking['rate_child']) + ($booking['rate_infant'] * $booking['rate_infant']) : $booking['rate_private'];
                    $book['bo_mange_id'][$booking['mange_id']][] = !empty($booking['boman_id']) ? $booking['boman_id'] : 0;

                    $boat_name[$booking['mange_id']] = !empty($booking['boat_name']) ? $booking['boat_name'] : '';
                    $color_id[$booking['mange_id']] = !empty($booking['color_id']) ? $booking['color_id'] : '';
                    $color_name[$booking['mange_id']] = !empty($booking['color_name']) ? $booking['color_name'] : '';
                    $color_hex[$booking['mange_id']] = !empty($booking['color_hex']) ? $booking['color_hex'] : '';
                    $guide_name[$booking['mange_id']] = !empty($booking['guide_name']) ? $booking['guide_name'] : '';
                }
                # --- get value booking extra chang --- #
                if ((in_array($booking['bec_id'], $first_ext) == false) && !empty($booking['bec_id'])) {
                    $first_ext[] = $booking['bec_id'];
                    $bec_id[$booking['id']][] = !empty($booking['bec_id']) ? $booking['bec_id'] : 0;
                    $bec_name[$booking['id']][] = !empty($booking['bec_name']) ? $booking['bec_name'] : $booking['extra_name'];
                    $bec_type[$booking['id']][] = !empty($booking['bec_type']) ? $booking['bec_type'] : 0;
                    $bec_adult[$booking['id']][] = !empty($booking['bec_adult']) ? $booking['bec_adult'] : 0;
                    $bec_child[$booking['id']][] = !empty($booking['bec_child']) ? $booking['bec_child'] : 0;
                    $bec_infant[$booking['id']][] = !empty($booking['bec_infant']) ? $booking['bec_infant'] : 0;
                    $bec_privates[$booking['id']][] = !empty($booking['bec_privates']) ? $booking['bec_privates'] : 0;
                    $bec_rate_adult[$booking['id']][] = !empty($booking['bec_rate_adult']) ? $booking['bec_rate_adult'] : 0;
                    $bec_rate_child[$booking['id']][] = !empty($booking['bec_rate_child']) ? $booking['bec_rate_child'] : 0;
                    $bec_rate_infant[$booking['id']][] = !empty($booking['bec_rate_infant']) ? $booking['bec_rate_infant'] : 0;
                    $bec_rate_private[$booking['id']][] = !empty($booking['bec_rate_private']) ? $booking['bec_rate_private'] : 0;
                    $bec_rate_total[$booking['id']][] = $booking['bec_type'] > 0 ? $booking['bec_type'] == 1 ? (($booking['bec_adult'] * $booking['bec_rate_adult']) + ($booking['bec_child'] * $booking['bec_rate_child']) + ($booking['bec_infant'] * $booking['bec_rate_infant'])) : ($booking['bec_privates'] * $booking['bec_rate_private']) : 0;
                }

                if (in_array($booking['bomanage_id'], $first_bomanage) == false) {
                    $first_managet[] = $booking['bomanage_id'];
                    $retrun_t = !empty($booking['pickup']) ? 1 : 2;
                    $managet['bomanage_id'][$booking['id']][$retrun_t] = !empty($booking['bomanage_id']) ? $booking['bomanage_id'] : 0;
                    $managet['id'][$booking['id']][$retrun_t] = !empty($booking['manget_id']) ? $booking['manget_id'] : 0;
                    $managet['car'][$booking['id']][$retrun_t] = !empty($booking['car_name']) ? $booking['car_name'] : '';
                    $managet['pickup'][$booking['id']][] = !empty($booking['pickup']) ? $booking['pickup'] : 0;
                    $managet['dropoff'][$booking['id']][] = !empty($booking['dropoff']) ? $booking['dropoff'] : 0;
                }
            }
        }
    }
    ?>
    <div class="job-sheet" id="div-boat-job-image" style="background-color: #FFF;">
        <!-- Header starts -->
        <div class="card-body pb-0">
            <div class="row">
                <span class="col-6 brand-logo"><img src="app-assets/images/logo/logo-500.png" height="50"></span>
                <span class="col-6 text-right" style="color: #000;">
                    บริษัท บลู แพลนเน็ต ฮอลิเดย์ จํากัด </br>
                    124/343 หมู่ที่ 5 ตำบลรัษฎา อําเภอเมือง จังหวัดภูเก็ต 83000
                </span>
            </div>
            <div class="text-center card-text">
                <h4 class="font-weight-bolder">Check-In</h4>
                <div class="badge badge-pill badge-light-danger">
                    <h5 class="m-0 pl-1 pr-1 text-danger"><?php echo date('j F Y', strtotime($travel_date)); ?></h5>
                </div>
            </div>
        </div>
        <!-- Header ends -->
        <!-- Body starts -->
        <div class="d-flex justify-content-between align-items-center header-actions mx-1 row mt-75 pt-1">
            <div class="col-4 text-left text-bold h4"></div>
            <div class="col-4 text-center text-bold h1"><?php echo $boat_name[$manage_id]; ?></div>
            <div class="col-4 text-right mb-50"></div>
        </div>

        <table class="tableprint">
            <thead class="">
                <tr>
                    <td colspan="10">ไกด์ : <?php echo $guide_name[$manage_id]; ?></td>
                    <td colspan="4" style="background-color: <?php echo $color_hex[$manage_id]; ?>;">
                        สี : <?php echo $color_name[$manage_id]; ?>
                    </td>
                </tr>
                <tr>
                    <th width="2%"></th>
                    <th width="5%">เวลารับ</th>
                    <th width="5%">Driver</th>
                    <th width="15%">เอเยนต์</th>
                    <th width="15%">ชื่อลูกค้า</th>
                    <th width="5%">V/C</th>
                    <th width="22%">โรงแรม</th>
                    <!-- <th width="5%">ห้อง</th> -->
                    <th class="text-center" width="1%">A</th>
                    <th class="text-center" width="1%">C</th>
                    <th class="text-center" width="1%">Inf</th>
                    <th class="text-center" width="1%">FOC</th>
                    <!-- <th class="text-center">รวม</th> -->
                    <th width="5%">COT</th>
                    <th>Remark</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $total_tourist = 0;
                $total_adult = 0;
                $total_child = 0;
                $total_infant = 0;
                $total_foc = 0;
                if (!empty($book['id'][$manage_id])) {
                    for ($a = 0; $a < count($book['id'][$manage_id]); $a++) {
                        $total_tourist = $total_tourist + $book['adult'][$manage_id][$a] + $book['child'][$manage_id][$a] + $book['infant'][$manage_id][$a] + $book['foc'][$manage_id][$a];
                        $total_adult = $total_adult + $book['adult'][$manage_id][$a];
                        $total_child = $total_child + $book['child'][$manage_id][$a];
                        $total_infant = $total_infant + $book['infant'][$manage_id][$a];
                        $total_foc = $total_foc + $book['foc'][$manage_id][$a];
                        $id = $book['id'][$manage_id][$a];
                        $class_tr = ($a % 2 == 1) ? 'table-active' : '';
                ?>
                        <tr class="<?php echo $class_tr; ?>">
                            <td class="text-center"><?php echo $book['check'][$manage_id][$a] > 0 ? '<i data-feather="check"></i>' : ''; ?></td>
                            <td class="bg-primary bg-lighten-4"><?php echo $book['start_pickup'][$manage_id][$a] != '00:00' ? $book['start_pickup'][$manage_id][$a] . ' - ' . $book['end_pickup'][$manage_id][$a] : ''; ?></td>
                            <td style="padding: 5px;"><?php echo (!empty($managet['car'][$id][1])) ? $managet['car'][$id][1] : ''; ?></td>
                            <td><?php echo $book['comp_name'][$manage_id][$a]; ?></td>
                            <td><?php echo !empty($book['telephone'][$manage_id][$a]) ? $book['cus_name'][$manage_id][$a] . ' <br>(' . $book['telephone'][$manage_id][$a] . ') ' . $book['language'][$manage_id][$a] : $book['cus_name'][$manage_id][$a] . $book['language'][$manage_id][$a]; ?></td>
                            <td><?php echo !empty($book['voucher'][$manage_id][$a]) ? $book['voucher'][$manage_id][$a] : $book['book_full'][$manage_id][$a]; ?></td>
                            <td class="cell-fit"><?php echo (!empty($hotel_name[$id])) ? $hotel_name[$id] : $outside[$id]; ?></td>
                            <td class="cell-fit"><?php echo (!empty($zone_pickup[$id])) ? $zone_pickup[$id] : ''; ?></td>
                            <!-- <td style="padding: 5px;">
                                <?php if ($pickup_type[$id] == 1) {
                                    echo (!empty($hotel_name[$id])) ? '<b>Pickup : </b>' . $hotel_name[$id] . $zone_pickup[$id] . '</br>' : '<b>Pickup : </b>' . $outside[$id] . $zone_pickup[$id] . '</br>';
                                    echo (!empty($dropoff_name[$id])) ? '<b>Dropoff : </b>' . $dropoff_name[$id] . $zone_dropoff[$id] : '<b>Dropoff : </b>' . $outside_dropoff[$id]  . $zone_dropoff[$id];
                                } else {
                                    echo 'เดินทางมาเอง';
                                } ?>
                            </td>
                            <td><?php echo $book['room_no'][$manage_id][$a]; ?></td> -->
                            <td class="text-center bg-warning bg-lighten-3"><?php echo $book['adult'][$manage_id][$a]; ?></td>
                            <td class="text-center bg-info bg-lighten-3"><?php echo $book['child'][$manage_id][$a]; ?></td>
                            <td class="text-center bg-warning bg-lighten-3"><?php echo $book['infant'][$manage_id][$a]; ?></td>
                            <td class="text-center bg-info bg-lighten-3"><?php echo $book['foc'][$manage_id][$a]; ?></td>
                            <!-- <td class="text-center"><?php echo !empty($bec_rate_total[$id]) ? number_format($book['total'][$manage_id][$a] + array_sum($bec_rate_total[$id])) : number_format($book['total'][$manage_id][$a]); ?></td> -->
                            <td class="text-nowrap"><b class="text-danger"><?php echo $book['cot'][$manage_id][$a] > 0 ? number_format($book['cot'][$manage_id][$a]) : ''; ?></b></td>
                            <td><b class="text-info">
                                    <?php if (!empty($bec_id[$id])) {
                                        for ($e = 0; $e < count($bec_name[$id]); $e++) {
                                            echo $e == 0 ? $bec_name[$id][$e]  : ' : ' . $bec_name[$id][$e];
                                        }
                                    }
                                    echo !empty($book['note'][$manage_id][$a]) ? ' / ' . $book['note'][$manage_id][$a] : ''; ?>
                                </b></td>
                        </tr>
                <?php }
                } ?>
            </tbody>
        </table>

        <div class="text-center mt-1 pb-2">
            <h4>
                <div class="badge badge-pill badge-light-warning">
                    <b class="text-danger">TOTAL <?php echo $total_tourist; ?></b> |
                    Adult : <?php echo $total_adult; ?>
                    Child : <?php echo $total_child; ?>
                    Infant : <?php echo $total_infant; ?>
                    FOC : <?php echo $total_foc; ?>
                </div>
            </h4>
        </div>
        <input type="hidden" id="name_img" name="name_img" value="<?php echo 'ใบจัดเรือ - ' . date('j F Y', strtotime($travel_date)); ?>">
        <!-- Body ends -->
    </div>
    <?php
} elseif (isset($_GET['action']) && $_GET['action'] == "customer" && !empty($_GET['date_travel']) && !empty($_GET['manage_id'])) {
    // get value from ajax
    $manage_id = $_GET['manage_id'] != "" ? $_GET['manage_id'] : 0;
    $travel_date = $_GET['date_travel'] != "" ? $_GET['date_travel'] : '0000-00-00';

    # --- show list boats booking --- #
    $first_cus = array();
    $bookings = $manageObj->showlistboats('customer', $manage_id, $travel_date, 'all', 'all', 'all', 'all',  'all', 'all', '', '', '');
    if (!empty($bookings)) {
        foreach ($bookings as $booking) {
            if ($booking['mange_id'] == $manage_id) {

                $boat_name = !empty($booking['boat_name']) ? $booking['boat_name'] : 0;

                if (in_array($booking['cus_id'], $first_cus) == false) {
                    $first_cus[] = $booking['cus_id'];
                    $cus_id[] = !empty($booking['cus_id']) ? $booking['cus_id'] : 0;
                    $cus_age[] = !empty($booking['cus_age']) ? $booking['cus_age'] : 0;
                    $nation_id[] = !empty($booking['nation_id']) ? $booking['nation_id'] : 0;
                    $age_name[] = !empty($booking['cus_age']) ? $booking['cus_age'] != 1 ? $booking['cus_age'] != 2 ? $booking['cus_age'] != 3 ? $booking['cus_age'] == 4 ? 'FOC' : '' : 'Infant' : 'Children' : 'Adult' : '';
                    $cus_name[] = !empty($booking['cus_name']) ? $booking['cus_name'] : '';
                    $id_card[] = !empty($booking['id_card']) ? $booking['id_card'] : '';
                    $birth_date[] = !empty($booking['birth_date']) && $booking['birth_date'] != '0000-00-00' ? date('j F Y', strtotime($booking['birth_date'])) : '';
                    $nation_name[] = !empty($booking['nation_name']) ? $booking['nation_name'] : '';
                    $voucher_no_agent[] = !empty($booking['voucher_no_agent']) ? $booking['voucher_no_agent'] : '';
                }
            }
        }
    ?>
        <div class="job-sheet" id="div-boat-job-image" style="background-color: #FFF;">
            <!-- Header starts -->
            <div class="card-body pb-0">
                <div class="row">
                    <span class="col-6 brand-logo"><img src="app-assets/images/logo/logo-500.png" height="50"></span>
                    <span class="col-6 text-right" style="color: #000;">
                        บริษัท บลู แพลนเน็ต ฮอลิเดย์ จํากัด </br>
                        124/343 หมู่ที่ 5 ตำบลรัษฎา อําเภอเมือง จังหวัดภูเก็ต 83000
                    </span>
                </div>
                <div class="text-center card-text">
                    <h4 class="font-weight-bolder text-black">ใบจัดเรือ</h4>
                    <div class="badge badge-pill badge-light-danger">
                        <h4 class="m-0 pl-1 pr-1 text-danger"><?php echo date('j F Y', strtotime($travel_date)); ?></h4>
                    </div>
                </div>
            </div>
            <!-- Header ends -->
            <!-- Body starts -->
            <?php

            ?>
            <div class="d-flex justify-content-between align-items-center header-actions mx-1 row mt-75 pt-1">
                <div class="col-4 text-left text-bold h4"></div>
                <div class="col-4 text-center text-bold h1 text-black"><?php echo $boat_name; ?></div>
                <div class="col-4 text-right mb-50"><span id="span-time"></span></div>
            </div>

            <table class="tableprint">
                <thead bgcolor="#DE2400" style="color: #FFF">
                    <tr>
                        <th class="text-center font-size-20" width="5%">ลำดับ</th>
                        <th class="text-center font-size-20" width="20%">ชื่อ</th>
                        <th class="text-center font-size-20" width="15%">V/C</th>
                        <th class="text-center font-size-20" width="15%">เซ็นชื่อ</th>
                        <th class="text-center font-size-20" width="15%">ID Passport/ ID Card</th>
                        <th class="text-center font-size-20" width="10%">สัญชาติ</th>
                        <th class="text-center font-size-20" width="10%">Birth Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $total_tourist = 0;
                    $total_adult = 0;
                    $total_child = 0;
                    $total_infant = 0;
                    $total_foc = 0;
                    $no = 1;
                    if (!empty($cus_id)) {
                        for ($i = 0; $i < count($cus_id); $i++) {
                            $total_adult = $cus_age[$i] == 1 ? $total_adult + 1 : $total_adult;
                            $total_child = $cus_age[$i] == 2 ? $total_child + 1 : $total_child;
                            $total_infant = $cus_age[$i] == 3 ? $total_infant + 1 : $total_infant;
                            $total_foc = $cus_age[$i] == 4 ? $total_foc + 1 : $total_foc;
                            $total_tourist = $total_tourist + 1;
                            $class_tr = ($i % 2 == 1) ? 'table-active' : '';
                    ?>
                            <tr class="<?php echo $class_tr; ?>">
                                <td class="text-center font-size-25"><?php echo $no; ?></td>
                                <td class="font-size-25"><?php echo $cus_name[$i]; ?></td>
                                <td class="font-size-25"><?php echo $voucher_no_agent[$i]; ?></td>
                                <td class="font-size-25"></td>
                                <td class="text-center font-size-25"><?php echo $id_card[$i]; ?></td>
                                <td class="text-center font-size-25"><?php echo $nation_name[$i]; ?></td>
                                <td class="text-center font-size-25"><?php echo $birth_date[$i]; ?></td>
                            </tr>
                    <?php $no++; }
                    } ?>
                </tbody>
            </table>

            <div class="text-center mt-1 pb-2">
                <h4>
                    <div class="badge badge-pill badge-light-warning">
                        <b class="text-danger">TOTAL <?php echo $total_tourist; ?></b> |
                        Adult : <?php echo $total_adult; ?>
                        Child : <?php echo $total_child; ?>
                        Infant : <?php echo $total_infant; ?>
                        FOC : <?php echo $total_foc; ?>
                    </div>
                </h4>
            </div>


            <input type="hidden" id="name_img" name="name_img" value="<?php echo 'ใบจัดเรือ - ' . date('j F Y', strtotime($travel_date)); ?>">
            <!-- Body ends -->
        </div>
<?php
    }
}
