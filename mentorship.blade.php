@extends('layouts.app')

@section('title', 'Mentorship Program - Revolution Trading Pros')
@section('description', 'Get personalized trading mentorship from professional traders and accelerate your learning journey.')

@section('content')
<!-- MENTORSHIP PAGE CONTENT -->
<section class="py-16 px-6 bg-slate-900">
  <div class="max-w-6xl mx-auto">
    <h1 class="text-4xl font-bold text-white mb-8 text-center">Trading Mentorship Program</h1>
    
    <div class="text-center mb-12">
      <p class="text-xl text-gray-300 mb-6">
        Get personalized guidance from professional traders and accelerate your learning journey
      </p>
    </div>
    
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
      <!-- Beginner Program -->
      <div class="bg-slate-800 p-6 rounded-lg">
        <h2 class="text-2xl font-semibold text-yellow-400 mb-4">Beginner Program</h2>
        <div class="text-3xl font-bold text-white mb-4">$297<span class="text-lg text-gray-400">/month</span></div>
        <ul class="text-gray-300 mb-6 space-y-2">
          <li>• 2 one-on-one sessions per month</li>
          <li>• Basic trading fundamentals</li>
          <li>• Risk management basics</li>
          <li>• Email support</li>
          <li>• Access to beginner resources</li>
        </ul>
        <a href="#" class="bg-yellow-400 text-gray-900 px-6 py-3 rounded font-semibold hover:bg-yellow-300 transition w-full block text-center">
          Start Learning
        </a>
      </div>
      
      <!-- Intermediate Program -->
      <div class="bg-slate-800 p-6 rounded-lg border-2 border-yellow-400">
        <div class="bg-yellow-400 text-gray-900 px-3 py-1 rounded-full text-sm font-semibold mb-4 inline-block">
          Most Popular
        </div>
        <h2 class="text-2xl font-semibold text-yellow-400 mb-4">Intermediate Program</h2>
        <div class="text-3xl font-bold text-white mb-4">$497<span class="text-lg text-gray-400">/month</span></div>
        <ul class="text-gray-300 mb-6 space-y-2">
          <li>• 4 one-on-one sessions per month</li>
          <li>• Advanced trading strategies</li>
          <li>• Portfolio management</li>
          <li>• Priority support</li>
          <li>• Live trading room access</li>
          <li>• Custom indicators</li>
        </ul>
        <a href="#" class="bg-yellow-400 text-gray-900 px-6 py-3 rounded font-semibold hover:bg-yellow-300 transition w-full block text-center">
          Level Up
        </a>
      </div>
      
      <!-- Advanced Program -->
      <div class="bg-slate-800 p-6 rounded-lg">
        <h2 class="text-2xl font-semibold text-yellow-400 mb-4">Advanced Program</h2>
        <div class="text-3xl font-bold text-white mb-4">$797<span class="text-lg text-gray-400">/month</span></div>
        <ul class="text-gray-300 mb-6 space-y-2">
          <li>• Unlimited one-on-one sessions</li>
          <li>• Institutional strategies</li>
          <li>• Advanced risk management</li>
          <li>• 24/7 support</li>
          <li>• All trading rooms</li>
          <li>• Proprietary tools</li>
          <li>• Performance tracking</li>
        </ul>
        <a href="#" class="bg-yellow-400 text-gray-900 px-6 py-3 rounded font-semibold hover:bg-yellow-300 transition w-full block text-center">
          Go Pro
        </a>
      </div>
    </div>
    
    <div class="bg-slate-800 p-8 rounded-lg">
      <h2 class="text-2xl font-semibold text-yellow-400 mb-6 text-center">What You'll Learn</h2>
      <div class="grid md:grid-cols-2 gap-8">
        <div>
          <h3 class="text-lg font-semibold text-white mb-4">Trading Fundamentals</h3>
          <ul class="text-gray-300 space-y-2">
            <li>• Market structure and dynamics</li>
            <li>• Technical analysis mastery</li>
            <li>• Risk management principles</li>
            <li>• Psychology and discipline</li>
          </ul>
        </div>
        <div>
          <h3 class="text-lg font-semibold text-white mb-4">Advanced Strategies</h3>
          <ul class="text-gray-300 space-y-2">
            <li>• Options strategies</li>
            <li>• Futures trading</li>
            <li>• Portfolio optimization</li>
            <li>• Institutional techniques</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
