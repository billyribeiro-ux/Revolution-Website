@extends('layouts.app')

@section('title', 'Our Mission - Revolution Trading Pros')
@section('description', 'Learn about our mission to democratize trading education and provide professional-grade tools to all traders.')

@section('content')
<!-- MISSION PAGE CONTENT -->
<section class="py-16 px-6 bg-slate-900">
  <div class="max-w-4xl mx-auto">
    <h1 class="text-4xl font-bold text-white mb-8 text-center">Our Mission</h1>
    
    <div class="prose prose-lg max-w-none text-gray-300">
      <div class="text-center mb-12">
        <p class="text-2xl text-yellow-400 font-semibold mb-6">
          "Democratizing Professional Trading Education"
        </p>
        <p class="text-xl">
          We believe every trader deserves access to the same tools and knowledge 
          used by professional institutions.
        </p>
      </div>
      
      <h2 class="text-2xl font-semibold text-yellow-400 mb-4">Our Vision</h2>
      <p class="mb-6">
        To create a world where individual traders have the same advantages as institutional 
        traders - access to professional-grade education, real-time market analysis, and 
        proven trading strategies that level the playing field.
      </p>
      
      <h2 class="text-2xl font-semibold text-yellow-400 mb-4">What We Stand For</h2>
      <div class="grid md:grid-cols-2 gap-8 mb-8">
        <div>
          <h3 class="text-lg font-semibold text-white mb-3">Education First</h3>
          <p class="mb-4">
            We prioritize education over quick profits. Our goal is to teach you how to 
            fish, not just give you fish. Every tool and strategy comes with comprehensive 
            education to help you understand the 'why' behind the 'what'.
          </p>
        </div>
        <div>
          <h3 class="text-lg font-semibold text-white mb-3">Transparency</h3>
          <p class="mb-4">
            We provide transparent performance metrics, honest market analysis, and 
            realistic expectations. No hype, no false promises - just real results 
            from real strategies.
          </p>
        </div>
        <div>
          <h3 class="text-lg font-semibold text-white mb-3">Community</h3>
          <p class="mb-4">
            Trading can be isolating. We've built a community where traders support 
            each other, share knowledge, and grow together. Success is better when 
            shared.
          </p>
        </div>
        <div>
          <h3 class="text-lg font-semibold text-white mb-3">Innovation</h3>
          <p class="mb-4">
            We continuously innovate and adapt to changing market conditions. Our 
            strategies evolve with the markets, ensuring you always have access to 
            cutting-edge trading techniques.
          </p>
        </div>
      </div>
      
      <h2 class="text-2xl font-semibold text-yellow-400 mb-4">Our Impact</h2>
      <div class="bg-slate-800 p-6 rounded-lg mb-8">
        <div class="grid md:grid-cols-3 gap-6 text-center">
          <div>
            <div class="text-3xl font-bold text-yellow-400 mb-2">50,000+</div>
            <div class="text-gray-300">Traders Educated</div>
          </div>
          <div>
            <div class="text-3xl font-bold text-yellow-400 mb-2">$2.5M+</div>
            <div class="text-gray-300">Profits Generated</div>
          </div>
          <div>
            <div class="text-3xl font-bold text-yellow-400 mb-2">95%</div>
            <div class="text-gray-300">Success Rate</div>
          </div>
        </div>
      </div>
      
      <h2 class="text-2xl font-semibold text-yellow-400 mb-4">Join Our Mission</h2>
      <p class="mb-6">
        Ready to be part of the trading revolution? Join thousands of traders who are 
        already benefiting from professional-grade education and tools.
      </p>
      
      <div class="text-center">
        <a href="/mentorship" class="bg-yellow-400 text-gray-900 px-8 py-3 rounded-lg font-semibold hover:bg-yellow-300 transition mr-4">
          Start Your Journey
        </a>
        <a href="/about" class="border border-yellow-400 text-yellow-400 px-8 py-3 rounded-lg font-semibold hover:bg-yellow-400 hover:text-gray-900 transition">
          Learn More
        </a>
      </div>
    </div>
  </div>
</section>
@endsection
