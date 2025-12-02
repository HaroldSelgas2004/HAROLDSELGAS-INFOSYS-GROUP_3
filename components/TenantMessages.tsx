import { useState } from 'react';
import { Card, CardContent, CardHeader, CardTitle } from './ui/card';
import { Avatar, AvatarFallback } from './ui/avatar';
import { Button } from './ui/button';
import { Input } from './ui/input';
import { MessageSquare, Send, Search } from 'lucide-react';
import { Badge } from './ui/badge';

interface Message {
  id: string;
  sender: string;
  senderRole: 'landlord' | 'tenant';
  content: string;
  timestamp: string;
  read: boolean;
}

interface Conversation {
  id: string;
  name: string;
  role: string;
  lastMessage: string;
  timestamp: string;
  unread: number;
  avatar: string;
}

export function TenantMessages() {
  const [selectedConversation, setSelectedConversation] = useState<string>('1');
  const [messageInput, setMessageInput] = useState('');

  const conversations: Conversation[] = [
    {
      id: '1',
      name: 'Landlord - Admin',
      role: 'Property Manager',
      lastMessage: 'The maintenance request has been scheduled for tomorrow.',
      timestamp: '10:30 AM',
      unread: 2,
      avatar: 'AD',
    },
    {
      id: '2',
      name: 'Building Security',
      role: 'Security',
      lastMessage: 'Your package has been delivered to the office.',
      timestamp: 'Yesterday',
      unread: 1,
      avatar: 'BS',
    },
    {
      id: '3',
      name: 'Maintenance Team',
      role: 'Maintenance',
      lastMessage: 'Your faucet has been fixed. Let us know if you have any issues.',
      timestamp: 'Nov 14',
      unread: 0,
      avatar: 'MT',
    },
  ];

  const messages: Message[] = [
    {
      id: '1',
      sender: 'You',
      senderRole: 'tenant',
      content: 'Hi, I submitted a maintenance request for the leaking faucet in my kitchen.',
      timestamp: '9:45 AM',
      read: true,
    },
    {
      id: '2',
      sender: 'Admin',
      senderRole: 'landlord',
      content: 'Hello John! I received your request. Our maintenance team will check it out.',
      timestamp: '10:15 AM',
      read: true,
    },
    {
      id: '3',
      sender: 'Admin',
      senderRole: 'landlord',
      content: 'The maintenance request has been scheduled for tomorrow between 10 AM - 2 PM. Please make sure someone is available to let them in.',
      timestamp: '10:30 AM',
      read: false,
    },
  ];

  const handleSendMessage = () => {
    if (messageInput.trim()) {
      // Handle message send
      setMessageInput('');
    }
  };

  return (
    <div className="grid grid-cols-1 lg:grid-cols-3 gap-6 h-[calc(100vh-250px)]">
      {/* Conversations List */}
      <Card className="lg:col-span-1">
        <CardHeader>
          <CardTitle className="flex items-center gap-2">
            <MessageSquare className="w-5 h-5" />
            Messages
          </CardTitle>
          <div className="relative mt-4">
            <Search className="w-4 h-4 text-gray-400 absolute left-3 top-1/2 transform -translate-y-1/2" />
            <Input placeholder="Search messages..." className="pl-10" />
          </div>
        </CardHeader>
        <CardContent className="p-0">
          <div className="divide-y">
            {conversations.map((conv) => (
              <div
                key={conv.id}
                onClick={() => setSelectedConversation(conv.id)}
                className={`p-4 cursor-pointer hover:bg-gray-50 transition-colors ${
                  selectedConversation === conv.id ? 'bg-blue-50' : ''
                }`}
              >
                <div className="flex items-start gap-3">
                  <Avatar className="w-10 h-10">
                    <AvatarFallback className="bg-blue-600 text-white">
                      {conv.avatar}
                    </AvatarFallback>
                  </Avatar>
                  <div className="flex-1 min-w-0">
                    <div className="flex items-center justify-between mb-1">
                      <p className="text-sm text-gray-800 truncate">{conv.name}</p>
                      {conv.unread > 0 && (
                        <Badge className="bg-red-500 text-white h-5 w-5 flex items-center justify-center p-0 text-xs">
                          {conv.unread}
                        </Badge>
                      )}
                    </div>
                    <p className="text-xs text-gray-500 mb-1">{conv.role}</p>
                    <p className="text-sm text-gray-600 truncate">{conv.lastMessage}</p>
                    <p className="text-xs text-gray-400 mt-1">{conv.timestamp}</p>
                  </div>
                </div>
              </div>
            ))}
          </div>
        </CardContent>
      </Card>

      {/* Message Thread */}
      <Card className="lg:col-span-2 flex flex-col">
        <CardHeader className="border-b">
          <div className="flex items-center gap-3">
            <Avatar className="w-10 h-10">
              <AvatarFallback className="bg-blue-600 text-white">AD</AvatarFallback>
            </Avatar>
            <div>
              <h3 className="text-gray-800">Landlord - Admin</h3>
              <p className="text-sm text-gray-500">Property Manager</p>
            </div>
          </div>
        </CardHeader>
        <CardContent className="flex-1 overflow-y-auto p-4">
          <div className="space-y-4">
            {messages.map((message) => (
              <div
                key={message.id}
                className={`flex ${message.senderRole === 'tenant' ? 'justify-end' : 'justify-start'}`}
              >
                <div
                  className={`max-w-[70%] rounded-lg p-3 ${
                    message.senderRole === 'tenant'
                      ? 'bg-blue-600 text-white'
                      : 'bg-gray-100 text-gray-800'
                  }`}
                >
                  <p className="text-sm mb-1">{message.content}</p>
                  <p
                    className={`text-xs ${
                      message.senderRole === 'tenant' ? 'text-blue-100' : 'text-gray-500'
                    }`}
                  >
                    {message.timestamp}
                  </p>
                </div>
              </div>
            ))}
          </div>
        </CardContent>
        <div className="border-t p-4">
          <div className="flex gap-2">
            <Input
              placeholder="Type your message..."
              value={messageInput}
              onChange={(e) => setMessageInput(e.target.value)}
              onKeyPress={(e) => e.key === 'Enter' && handleSendMessage()}
            />
            <Button onClick={handleSendMessage} className="gap-2">
              <Send className="w-4 h-4" />
              Send
            </Button>
          </div>
        </div>
      </Card>
    </div>
  );
}
