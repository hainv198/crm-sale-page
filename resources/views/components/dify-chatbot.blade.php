@if(config('services.dify.enabled') && config('services.dify.token') && config('services.dify.id'))
    <!-- Dify Chatbot Widget Embed -->
    <script>
        window.difyChatbotConfig = {
            token: '{{ config('services.dify.token') }}',
            baseUrl: '{{ config('services.dify.base_url', 'https://api.dify.ai') }}'
        }
    </script>
    <script
        src="https://udify.app/embed.min.js"
        id="{{ config('services.dify.id') }}"
        defer>
    </script>
@endif
