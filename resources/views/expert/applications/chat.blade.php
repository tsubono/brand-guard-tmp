<x-applications.chat
    :application="$application"
    :messages="$messages"
    chat-send-route="expert.applications.chat-send"
    current-user-type="expert_users"
    :current-user-id="auth('expert')->id()"
/>
