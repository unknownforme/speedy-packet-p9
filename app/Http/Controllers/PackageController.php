<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\User;
use App\Models\ShippingMethod;
use App\Services\PackageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use App\Notifications\PackageStatusUpdated;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Writer\SvgWriter;

class PackageController extends Controller
{
    protected $packageService;

    public function __construct(PackageService $packageService)
    {
        $this->packageService = $packageService;
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Package::query();

        // 1. Access Control
        if (!$user->hasRole('Admin')) {
            $query->where(function($q) use ($user) {
                $q->where('receiver_id', $user->id)
                  ->orWhere('company_id', $user->company_id ?? 0);
            });
        }

        // 2. Filters
        if ($request->filled('status')) {
            $query->where('current_status', $request->status);
        }

        if ($request->filled('province')) {
            $query->where('destination_province', 'like', '%' . $request->province . '%');
        }

        $packages = $query->orderBy('created_at', 'desc')->get();

        return view('packages.index', compact('packages'));
    }

    public function create()
    {
        $methods = ShippingMethod::all();
        $provinces = ['Groningen', 'Friesland', 'Drenthe', 'Overijssel', 'Flevoland', 'Gelderland', 'Utrecht', 'Noord-Holland', 'Zuid-Holland', 'Zeeland', 'Noord-Brabant', 'Limburg'];
        return view('packages.create', compact('methods', 'provinces'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'shipping_method_id' => 'required|exists:shipping_methods,id',
            'weight_grams' => 'required|integer|min:1',
            'length_cm' => 'required|integer|min:1',
            'width_cm' => 'required|integer|min:1',
            'height_cm' => 'required|integer|min:1',
            'destination_province' => 'required|string',
            'receiver_email' => 'required|email',
            'receiver_street' => 'required|string',
            'receiver_city' => 'required|string',
            'receiver_house_number' => 'required|integer',
        ]);

        $validated['sender_id'] = Auth::id();
        $validated['sender_email'] = Auth::user()->email;
        $package = $this->packageService->createPackage($validated);
        
        Notification::route('mail', $package->receiver_email)->notify(new PackageStatusUpdated($package));

        return redirect()->route('packages.show', $package->id)->with('success', 'Package registered successfully! You can now print the QR code.');
    }

    public function show(Package $package)
    {
        if (Auth::user()->id !== $package->receiver_id && Auth::user()->company_id !== $package->company_id) {
            if (!Auth::user()->hasRole('Admin')) {
                abort(403);
            }
        }

        $qrCode = new QrCode($package->tracking_number);
        $svgWriter = new \Endroid\QrCode\Writer\SvgWriter();
        $svgResult = $svgWriter->write($qrCode);
        $qrSvg = $svgResult->getString();

        // Use simple string replacement to ensure dimensions are present for PDF engines.
        $qrSvg = str_replace('width="', 'width="300" ', $qrSvg);
        $qrSvg = str_replace('height="', 'height="300" ', $qrSvg);

        return view('packages.show', compact('package', 'qrSvg'));
    }

    public function showQrCode(Package $package)
    {
        $qrCode = new QrCode($package->tracking_number);
        $writer = new PngWriter();
        $result = $writer->write($qrCode);
        return response($result->getString(), 200)->header('Content-Type', 'image/png');
    }

    public function printLabel(Package $package)
    {
        $qrCode = new QrCode($package->tracking_number);
        $svgWriter = new \Endroid\QrCode\Writer\SvgWriter();
        $svgResult = $svgWriter->write($qrCode);
        $qrSvg = $svgResult->getString();

        return view('packages.label', compact('package', 'qrSvg'));
    }
}
