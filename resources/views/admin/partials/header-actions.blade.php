<button type="button" onclick="openAiModal()" class="btn-ai-sparkle">
    <i class="fa-solid fa-wand-magic-sparkles"></i>
    <span>Write with ChatGPT</span>
</button>
<button type="button" onclick="openKeyModal()" class="btn-action-top">
    <i class="fa-solid fa-key" style="color: {{ $hasOpenAiKey ? '#10b981' : '#f59e0b' }};"></i>
    <span>{{ $hasOpenAiKey ? 'ChatGPT API Active' : 'Set ChatGPT Key' }}</span>
</button>
<a href="{{ url('/clear-cache') }}" class="btn-action-top">
    <i class="fa-solid fa-broom"></i>
    <span>Clear Cache</span>
</a>
<a href="{{ admin_url('/logout') }}" class="btn-action-top" style="color:#ef4444; border-color:#fee2e2; background:#fff5f5;">
    <i class="fa-solid fa-power-off"></i>
    <span>Exit</span>
</a>