import { useState, useRef, useEffect } from 'react';
import { X, Send, Sparkles, Bot, User, Lightbulb, TrendingUp, AlertCircle, DollarSign } from 'lucide-react';
import { Button } from './ui/button';
import { Textarea } from './ui/textarea';
import { Badge } from './ui/badge';

interface Message {
  id: number;
  text: string;
  sender: 'user' | 'ai';
  timestamp: Date;
  suggestions?: string[];
}

interface AIAssistantProps {
  onClose: () => void;
  userType: 'landlord' | 'tenant';
}

export function AIAssistant({ onClose, userType }: AIAssistantProps) {
  const [messages, setMessages] = useState<Message[]>([
    {
      id: 1,
      text: userType === 'landlord' 
        ? "👋 Hello! I'm your AI assistant. I can help you with:\n\n• Tenant screening & recommendations\n• Rent optimization strategies\n• Maintenance predictions\n• Financial forecasting\n• Automated responses to common queries\n• Occupancy insights\n\nWhat would you like help with today?"
        : "👋 Hello! I'm your AI assistant. I can help you with:\n\n• Payment reminders & history\n• Maintenance request status\n• Quick answers to common questions\n• Understanding your lease terms\n• Finding important announcements\n\nWhat can I help you with today?",
      sender: 'ai',
      timestamp: new Date(),
      suggestions: userType === 'landlord' 
        ? ['Optimize my room pricing', 'Predict upcoming maintenance', 'Review tenant applications', 'Generate financial report']
        : ['When is my rent due?', 'Track maintenance request', 'View payment history', 'Contact landlord']
    }
  ]);
  const [inputText, setInputText] = useState('');
  const [isTyping, setIsTyping] = useState(false);
  const messagesEndRef = useRef<HTMLDivElement>(null);

  const scrollToBottom = () => {
    messagesEndRef.current?.scrollIntoView({ behavior: 'smooth' });
  };

  useEffect(() => {
    scrollToBottom();
  }, [messages]);

  const landlordResponses: Record<string, string> = {
    'optimize my room pricing': "📊 Based on market analysis and your current occupancy rate of 84.6%, here are my recommendations:\n\n• Solo rooms: $450/month → $475/month (+5.5%)\n• Duo rooms: $650/month → $680/month (+4.6%)\n• Squad rooms: $900/month (maintain current price)\n\nReasoning:\n✓ High occupancy suggests demand\n✓ Local market rates are 8% higher\n✓ Your amenities justify premium pricing\n\nEstimated increase: +$550/month = $6,600/year",
    'predict upcoming maintenance': "🔧 AI Predictive Maintenance Analysis:\n\nHIGH PRIORITY (Next 30 days):\n• Room 205 - AC system shows declining efficiency (85% confidence)\n• Room 301 - Plumbing pressure drop detected (72% confidence)\n\nMEDIUM PRIORITY (60-90 days):\n• Common area lighting - Expected bulb failures\n• Water heater - Annual maintenance due\n\nRecommendation: Schedule preventive maintenance for Room 205 AC to avoid emergency repairs. Estimated savings: $200-$400",
    'review tenant applications': "👥 AI Tenant Screening Summary:\n\n3 pending applications analyzed:\n\n1️⃣ Sarah Johnson - HIGHLY RECOMMENDED ⭐\n• Credit score: 780\n• Income: 4.2x rent requirement\n• Employment: Stable (5 years)\n• Risk score: Low (9.2/10)\n\n2️⃣ Mike Chen - RECOMMENDED ✓\n• Credit score: 720\n• Income: 3.8x rent requirement  \n• Employment: New job (2 months)\n• Risk score: Medium-Low (7.8/10)\n\n3️⃣ John Smith - REVIEW NEEDED ⚠️\n• Credit score: 650\n• Income: 2.9x rent requirement\n• Employment: Freelance\n• Risk score: Medium (6.5/10)",
    'generate financial report': "💰 AI Financial Analysis - November 2025:\n\nREVENUE INSIGHTS:\n• Total collected: $9,900 (+12% vs Oct)\n• Outstanding payments: $450 (4.5%)\n• Collection rate: 95.5% ✓\n\nEXPENSE FORECAST:\n• Predicted maintenance: $800\n• Utilities: $1,200\n• Insurance: $450\n• Net profit estimate: $7,450\n\nTRENDS:\n📈 Occupancy trending up (+8% QoQ)\n📈 Revenue per room up 5%\n⚠️ Maintenance costs up 15%\n\nRECOMMENDATION: Set aside $2,000 for predicted maintenance this quarter"
  };

  const tenantResponses: Record<string, string> = {
    'when is my rent due?': "📅 Your rent payment details:\n\n• Monthly rent: $450\n• Due date: 1st of each month\n• Grace period: Until the 5th\n• Late fee: $25 after grace period\n• Next payment: December 1, 2025\n\nPayment methods:\n✓ Online portal (instant)\n✓ Bank transfer\n✓ Check/Cash\n\nTip: Set up auto-pay to never miss a payment!",
    'track maintenance request': "🔧 Your maintenance request status:\n\nRequest #1247 - AC not cooling properly\n• Submitted: Nov 15, 2025\n• Priority: Medium\n• Status: IN PROGRESS 🟡\n• Technician: John Smith\n• Scheduled: Nov 20, 2025 (2:00 PM)\n\nRequest #1198 - Leaky faucet  \n• Submitted: Nov 10, 2025\n• Status: COMPLETED ✅\n• Completed: Nov 12, 2025\n\nExpected resolution: Within 24 hours of scheduled appointment",
    'view payment history': "💳 Payment History - Last 6 Months:\n\n• November 2025: $450 ✅ (Paid Nov 1)\n• October 2025: $450 ✅ (Paid Oct 1)\n• September 2025: $450 ✅ (Paid Sep 1)\n• August 2025: $450 ✅ (Paid Aug 1)\n• July 2025: $450 ✅ (Paid Jul 3)\n• June 2025: $450 ✅ (Paid Jun 1)\n\nTotal paid: $2,700\nOn-time payments: 6/6 (100%) 🌟\nStatus: Excellent payment record!\n\nYou're eligible for the Good Tenant Discount next lease renewal!",
    'contact landlord': "📞 Landlord Contact Information:\n\nProperty Manager: BoardingHub Admin\n• Office hours: Mon-Fri, 9AM-5PM\n• Phone: (555) 123-4567\n• Email: admin@boardinghub.com\n• Emergency: (555) 911-HELP\n\nPreferred contact methods:\n1. Message system (fastest response)\n2. Email (within 24 hours)\n3. Phone (office hours)\n\nFor emergencies (water leaks, no power, security issues), call the emergency line anytime.\n\nWould you like me to draft a message to send?"
  };

  const handleSendMessage = (text?: string) => {
    const messageText = text || inputText.trim();
    if (!messageText) return;

    const userMessage: Message = {
      id: messages.length + 1,
      text: messageText,
      sender: 'user',
      timestamp: new Date()
    };

    setMessages(prev => [...prev, userMessage]);
    setInputText('');
    setIsTyping(true);

    // Simulate AI response
    setTimeout(() => {
      const responses = userType === 'landlord' ? landlordResponses : tenantResponses;
      const responseKey = messageText.toLowerCase();
      const responseText = responses[responseKey] || generateSmartResponse(messageText);

      const aiMessage: Message = {
        id: messages.length + 2,
        text: responseText,
        sender: 'ai',
        timestamp: new Date(),
        suggestions: getFollowUpSuggestions(messageText)
      };

      setMessages(prev => [...prev, aiMessage]);
      setIsTyping(false);
    }, 1500);
  };

  const generateSmartResponse = (query: string) => {
    const lowerQuery = query.toLowerCase();
    
    if (lowerQuery.includes('rent') || lowerQuery.includes('payment') || lowerQuery.includes('price')) {
      return userType === 'landlord'
        ? "💡 I can help you analyze rent pricing strategies. Based on current market data, I recommend reviewing competitor pricing in your area and adjusting based on your occupancy rate. Would you like me to generate a detailed pricing optimization report?"
        : "💡 For rent payment questions, I can help you with due dates, payment methods, and payment history. Your rent is $450/month, due on the 1st. Would you like to set up a payment reminder?";
    }
    
    if (lowerQuery.includes('maintenance') || lowerQuery.includes('repair') || lowerQuery.includes('fix')) {
      return userType === 'landlord'
        ? "🔧 I can analyze maintenance patterns and predict upcoming issues. Based on your property data, I recommend scheduling preventive maintenance quarterly. Would you like to see the predictive maintenance report?"
        : "🔧 I can help you track maintenance requests and understand the repair process. You currently have 2 active requests. Would you like me to show you the status details?";
    }

    if (lowerQuery.includes('tenant') || lowerQuery.includes('occupant')) {
      return "👥 I can assist with tenant management, screening, and communication. What specific aspect would you like help with?";
    }

    if (lowerQuery.includes('report') || lowerQuery.includes('analysis') || lowerQuery.includes('forecast')) {
      return "📊 I can generate detailed reports and forecasts. What type of analysis would you like? Financial, occupancy, maintenance, or tenant insights?";
    }

    return `🤖 I understand you're asking about "${query}". I can help you with:\n\n${userType === 'landlord' 
      ? '• Property management optimization\n• Financial forecasting\n• Tenant screening\n• Maintenance predictions\n• Automated communications'
      : '• Rent payments & history\n• Maintenance requests\n• Lease information\n• Announcements\n• Contacting your landlord'
    }\n\nCould you provide more details about what you need?`;
  };

  const getFollowUpSuggestions = (query: string): string[] => {
    if (userType === 'landlord') {
      return ['Show more insights', 'Export this report', 'Set up automation', 'Schedule reminder'];
    } else {
      return ['Set reminder', 'Contact landlord', 'View more details', 'Submit request'];
    }
  };

  return (
    <div className="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
      <div className="bg-white rounded-2xl shadow-2xl w-full max-w-2xl h-[600px] flex flex-col">
        {/* Header */}
        <div className="bg-gradient-to-r from-purple-600 to-blue-600 p-4 rounded-t-2xl flex items-center justify-between text-white">
          <div className="flex items-center gap-3">
            <div className="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center">
              <Sparkles className="w-5 h-5" />
            </div>
            <div>
              <h3 className="font-semibold">AI Assistant</h3>
              <p className="text-sm text-purple-100">Powered by intelligent automation</p>
            </div>
          </div>
          <Button variant="ghost" size="icon" onClick={onClose} className="text-white hover:bg-white/20">
            <X className="w-5 h-5" />
          </Button>
        </div>

        {/* AI Features Banner */}
        <div className="px-4 py-3 bg-gradient-to-r from-purple-50 to-blue-50 border-b flex items-center gap-4 overflow-x-auto">
          <Badge className="bg-purple-500 gap-1 whitespace-nowrap">
            <Lightbulb className="w-3 h-3" />
            Smart Suggestions
          </Badge>
          <Badge className="bg-blue-500 gap-1 whitespace-nowrap">
            <TrendingUp className="w-3 h-3" />
            Predictive Analytics
          </Badge>
          <Badge className="bg-green-500 gap-1 whitespace-nowrap">
            <AlertCircle className="w-3 h-3" />
            Auto-Alerts
          </Badge>
          <Badge className="bg-orange-500 gap-1 whitespace-nowrap">
            <DollarSign className="w-3 h-3" />
            Cost Optimization
          </Badge>
        </div>

        {/* Messages */}
        <div className="flex-1 overflow-y-auto p-4 space-y-4 bg-gray-50">
          {messages.map((message) => (
            <div key={message.id}>
              <div className={`flex gap-3 ${message.sender === 'user' ? 'justify-end' : 'justify-start'}`}>
                {message.sender === 'ai' && (
                  <div className="w-8 h-8 rounded-full bg-gradient-to-br from-purple-500 to-blue-500 flex items-center justify-center text-white flex-shrink-0">
                    <Bot className="w-5 h-5" />
                  </div>
                )}
                <div className={`max-w-md ${message.sender === 'user' ? 'order-2' : 'order-1'}`}>
                  <div
                    className={`rounded-2xl px-4 py-3 ${
                      message.sender === 'user'
                        ? 'bg-blue-600 text-white'
                        : 'bg-white border border-gray-200 text-gray-900'
                    }`}
                  >
                    <p className="whitespace-pre-wrap">{message.text}</p>
                  </div>
                  <p className="text-xs text-gray-500 mt-1 px-2">
                    {message.timestamp.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}
                  </p>
                  
                  {/* Quick Suggestions */}
                  {message.suggestions && message.sender === 'ai' && (
                    <div className="flex flex-wrap gap-2 mt-2">
                      {message.suggestions.map((suggestion, idx) => (
                        <Button
                          key={idx}
                          variant="outline"
                          size="sm"
                          onClick={() => handleSendMessage(suggestion)}
                          className="text-xs bg-white hover:bg-gray-50"
                        >
                          {suggestion}
                        </Button>
                      ))}
                    </div>
                  )}
                </div>
                {message.sender === 'user' && (
                  <div className="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-white flex-shrink-0">
                    <User className="w-5 h-5" />
                  </div>
                )}
              </div>
            </div>
          ))}
          
          {isTyping && (
            <div className="flex gap-3">
              <div className="w-8 h-8 rounded-full bg-gradient-to-br from-purple-500 to-blue-500 flex items-center justify-center text-white">
                <Bot className="w-5 h-5" />
              </div>
              <div className="bg-white border border-gray-200 rounded-2xl px-4 py-3">
                <div className="flex gap-1">
                  <div className="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style={{ animationDelay: '0ms' }}></div>
                  <div className="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style={{ animationDelay: '150ms' }}></div>
                  <div className="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style={{ animationDelay: '300ms' }}></div>
                </div>
              </div>
            </div>
          )}
          
          <div ref={messagesEndRef} />
        </div>

        {/* Input */}
        <div className="p-4 border-t bg-white rounded-b-2xl">
          <div className="flex gap-2">
            <Textarea
              placeholder="Ask me anything..."
              value={inputText}
              onChange={(e) => setInputText(e.target.value)}
              onKeyPress={(e) => {
                if (e.key === 'Enter' && !e.shiftKey) {
                  e.preventDefault();
                  handleSendMessage();
                }
              }}
              className="resize-none"
              rows={1}
            />
            <Button onClick={() => handleSendMessage()} className="gap-2 bg-gradient-to-r from-purple-600 to-blue-600">
              <Send className="w-4 h-4" />
            </Button>
          </div>
        </div>
      </div>
    </div>
  );
}
