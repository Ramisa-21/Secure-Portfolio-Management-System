<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ResourceHubController extends Controller
{
    public function index()
    {
        
        $resources = [
            'Case-Study Templates' => [
                ['name' => 'Behance Case Study Template', 'link' => 'https://www.behance.net/templates'],
                ['name' => 'UX Case Study Template', 'link' => 'https://uxdesign.cc/case-study-template'],
            ],
            'Top Mockups' => [
                ['name' => 'Free PSD Mockups', 'link' => 'https://www.freepik.com/free-psd-mockups'],
                ['name' => 'Smart Mockups', 'link' => 'https://smartmockups.com/'],
            ],
            'Inspiration & Guides' => [
                ['name' => 'Portfolio Inspiration', 'link' => 'https://www.awwwards.com/'],
                ['name' => 'Step-by-Step Portfolio Guide', 'link' => 'https://medium.com/@portfolio-guide'],
            ],
            'Portfolio Checklist' => [
                ['name' => 'Complete Portfolio Checklist', 'link' => 'https://www.behance.net/checklist'],
            ]
        ];

        return view('resources.index', compact('resources'));
    }
    // Show admin manage resource page
    public function manage()
    {
        
        $resources = [
            ['title' => 'Behance Case Study Template', 'link' => 'https://www.behance.net/templates'],
            ['title' => 'UX Case Study Template', 'link' => 'https://uxdesign.cc/case-study-template'],
            ['title' => 'Free PSD Mockups', 'link' => 'https://www.freepik.com/free-psd-mockups'],
            ['title' => 'Smart Mockups', 'link' => 'https://smartmockups.com/'],
            ['title' => 'Portfolio Inspiration', 'link' => 'https://www.awwwards.com/'],
            ['title' => 'Step-by-Step Portfolio Guide', 'link' => 'https://medium.com/@portfolio-guide'],
            ['title' => 'Complete Portfolio Checklist', 'link' => 'https://www.behance.net/checklist'],
        ];

        
        return view('admin.resources.manage', compact('resources'));
            
    }

        
    

    
    public function update(Request $request, $index)
    {
        

        return back()->with('success', 'Resource updated successfully');
    }

    // Delete resource
    public function destroy($index)
    {
        // unset($resources[$index]);

        return back()->with('success', 'Resource deleted successfully');
    }
    public function add(Request $request)
    {
        
        $request->validate([
            'title' => 'required|string',
            'link' => 'required|url',
        ]);

        
        return back()->with('success', 'Resource added successfully!');
    }
}