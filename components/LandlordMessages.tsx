import { useState } from 'react';
import { MessageSquare, Send, Search, MoreVertical, Paperclip, Smile } from 'lucide-react';
import { Button } from './ui/button';
import { Input } from './ui/input';
import { Textarea } from './ui/textarea';
import { Avatar, AvatarFallback } from './ui/avatar';
import { Badge } from './ui/badge';

interface Message {
  id: number;
  text: string;
  sender: string;
  time: string;
  isOwn: boolean;
}

interface Conversation {
  id: number;
  name: string;
  room: string;
  lastMessage: string;
  time: string;
  unread: number;
  avatar: string;
}

export function LandlordMessages() {
  const [conversations] = useState<Conversation[]>([
    { id: 1, name: 'John Doe', room: 'Room 101', lastMessage: 'Hi, I have a question about the rent...', time: '10:30 AM', unread: 2, avatar: 'JD' },
    { id: 2, name: 'Jane Smith', room: 'Room 205', lastMessage: 'Thank you for fixing the AC!', time: '9:15 AM', unread: 0, avatar: 'JS' },
    { id: 3, name: 'Mike Johnson', room: 'Room 304', lastMessage: 'Is it possible to extend my stay?', time: 'Yesterday', unread: 1, avatar: 'MJ' },
    { id: 4, name: 'Sarah Williams', room: 'Room 102', lastMessage: 'The internet seems slow today', time: 'Yesterday', unread: 0, avatar: 'SW' },
    { id: 5, name: 'Robert Brown', room: 'Room 401', lastMessage: 'When is the next payment due?', time: '2 days ago', unread: 2, avatar: 'RB' },
  ]);

  const [selectedConversation, setSelectedConversation] = useState<number>(1);
  const [messageText, setMessageText] = useState('');
  const [messages, setMessages] = useState<Message[]>([
    { id: 1, text: 'Hi, I have a question about the rent payment', sender: 'John Doe', time: '10:15 AM', isOwn: false },
    { id: 2, text: 'Of course! What would you like to know?', sender: 'Landlord', time: '10:18 AM', isOwn: true },
    { id: 3, text: 'Can I pay a few days late this month? I have a family emergency', sender: 'John Doe', time: '10:20 AM', isOwn: false },
    { id: 4, text: 'I understand. Yes, you can pay by the 5th. I hope everything is okay with your family.', sender: 'Landlord', time: '10:22 AM', isOwn: true },
    { id: 5, text: 'Thank you so much! I really appreciate your understanding.', sender: 'John Doe', time: '10:30 AM', isOwn: false },
  ]);

  const handleSendMessage = () => {
    if (messageText.trim()) {
      const newMessage: Message = {
        id: messages.length + 1,
        text: messageText,
        sender: 'Landlord',
        time: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }),
        isOwn: true,
      };
      setMessages([...messages, newMessage]);
      setMessageText('');
    }
  };

  const selectedConv = conversations.find(c => c.id === selectedConversation);

  return (
    <div className="h-[calc(100vh-200px)]">
      <div className="mb-6">
        <h2 className="text-gray-800 mb-1">Messages</h2>
        <p className="text-gray-600 text-sm">Communicate with your tenants</p>
      </div>

      <div className="bg-white rounded-xl shadow-lg overflow-hidden h-[calc(100%-80px)] flex">
        {/* Conversations List */}
        <div className="w-80 border-r border-gray-200 flex flex-col">
          <div className="p-4 border-b border-gray-200">
            <div className="relative">
              <Search className="w-4 h-4 text-gray-400 absolute left-3 top-1/2 transform -translate-y-1/2" />
              <Input placeholder="Search conversations..." className="pl-9" />
            </div>
          </div>

          <div className="flex-1 overflow-y-auto">
            {conversations.map((conv) => (
              <div
                key={conv.id}
                onClick={() => setSelectedConversation(conv.id)}
                className={`p-4 border-b border-gray-100 cursor-pointer hover:bg-gray-50 transition-colors ${
                  selectedConversation === conv.id ? 'bg-blue-50' : ''
                }`}
              >
                <div className="flex items-start gap-3">
                  <Avatar className="w-12 h-12">
                    <AvatarFallback className="bg-gradient-to-br from-blue-500 to-blue-600 text-white">
                      {conv.avatar}
                    </AvatarFallback>
                  </Avatar>
                  <div className="flex-1 min-w-0">
                    <div className="flex items-center justify-between mb-1">
                      <p className="text-gray-900 truncate">{conv.name}</p>
                      <span className="text-xs text-gray-500">{conv.time}</span>
                    </div>
                    <p className="text-xs text-gray-500 mb-1">{conv.room}</p>
                    <p className="text-sm text-gray-600 truncate">{conv.lastMessage}</p>
                  </div>
                  {conv.unread > 0 && (
                    <Badge className="bg-blue-500 h-5 w-5 flex items-center justify-center p-0">
                      {conv.unread}
                    </Badge>
                  )}
                </div>
              </div>
            ))}
          </div>
        </div>

        {/* Chat Area */}
        <div className="flex-1 flex flex-col">
          {/* Chat Header */}
          {selectedConv && (
            <div className="p-4 border-b border-gray-200 flex items-center justify-between bg-gray-50">
              <div className="flex items-center gap-3">
                <Avatar className="w-10 h-10">
                  <AvatarFallback className="bg-gradient-to-br from-blue-500 to-blue-600 text-white">
                    {selectedConv.avatar}
                  </AvatarFallback>
                </Avatar>
                <div>
                  <p className="text-gray-900">{selectedConv.name}</p>
                  <p className="text-xs text-gray-500">{selectedConv.room}</p>
                </div>
              </div>
              <Button variant="ghost" size="icon">
                <MoreVertical className="w-5 h-5" />
              </Button>
            </div>
          )}

          {/* Messages */}
          <div className="flex-1 overflow-y-auto p-4 space-y-4 bg-gray-50">
            {messages.map((message) => (
              <div
                key={message.id}
                className={`flex ${message.isOwn ? 'justify-end' : 'justify-start'}`}
              >
                <div className={`max-w-md ${message.isOwn ? 'order-2' : 'order-1'}`}>
                  <div
                    className={`rounded-2xl px-4 py-2 ${
                      message.isOwn
                        ? 'bg-blue-600 text-white'
                        : 'bg-white text-gray-900 border border-gray-200'
                    }`}
                  >
                    <p>{message.text}</p>
                  </div>
                  <p className={`text-xs text-gray-500 mt-1 ${message.isOwn ? 'text-right' : 'text-left'}`}>
                    {message.time}
                  </p>
                </div>
              </div>
            ))}
          </div>

          {/* Message Input */}
          <div className="p-4 border-t border-gray-200 bg-white">
            <div className="flex items-end gap-2">
              <Button variant="ghost" size="icon" className="mb-1">
                <Paperclip className="w-5 h-5 text-gray-400" />
              </Button>
              <div className="flex-1">
                <Textarea
                  placeholder="Type your message..."
                  value={messageText}
                  onChange={(e) => setMessageText(e.target.value)}
                  onKeyPress={(e) => {
                    if (e.key === 'Enter' && !e.shiftKey) {
                      e.preventDefault();
                      handleSendMessage();
                    }
                  }}
                  className="resize-none"
                  rows={1}
                />
              </div>
              <Button variant="ghost" size="icon" className="mb-1">
                <Smile className="w-5 h-5 text-gray-400" />
              </Button>
              <Button onClick={handleSendMessage} className="gap-2 mb-1">
                <Send className="w-4 h-4" />
                Send
              </Button>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}
