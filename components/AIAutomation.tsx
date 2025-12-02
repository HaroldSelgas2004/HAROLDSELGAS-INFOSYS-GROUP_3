import { useState } from 'react';
import { Sparkles, Zap, Brain, TrendingUp, Bell, MessageSquare, DollarSign, Clock, ToggleLeft, ToggleRight, Settings } from 'lucide-react';
import { Card } from './ui/card';
import { Button } from './ui/button';
import { Badge } from './ui/badge';
import { Switch } from './ui/switch';

interface AutomationFeature {
  id: string;
  title: string;
  description: string;
  enabled: boolean;
  category: 'communication' | 'financial' | 'maintenance' | 'analytics';
  icon: any;
  stats?: string;
  color: string;
}

export function AIAutomation() {
  const [automations, setAutomations] = useState<AutomationFeature[]>([
    {
      id: 'rent-reminders',
      title: 'Smart Rent Reminders',
      description: 'Automatically send personalized rent reminders 3 days before due date',
      enabled: true,
      category: 'communication',
      icon: Bell,
      stats: '95% on-time payment rate',
      color: 'bg-blue-500'
    },
    {
      id: 'late-payment-alerts',
      title: 'Late Payment Automation',
      description: 'Auto-escalate overdue payments with progressive reminders',
      enabled: true,
      category: 'financial',
      icon: DollarSign,
      stats: 'Saved 12 hours/month',
      color: 'bg-green-500'
    },
    {
      id: 'maintenance-prediction',
      title: 'Predictive Maintenance',
      description: 'AI predicts maintenance needs before issues occur',
      enabled: true,
      category: 'maintenance',
      icon: Brain,
      stats: '$2,400 saved this year',
      color: 'bg-purple-500'
    },
    {
      id: 'auto-responses',
      title: 'Smart Auto-Responses',
      description: 'AI-generated responses to common tenant questions',
      enabled: false,
      category: 'communication',
      icon: MessageSquare,
      stats: '80% of queries answered instantly',
      color: 'bg-blue-500'
    },
    {
      id: 'rent-optimization',
      title: 'Dynamic Pricing',
      description: 'AI adjusts room prices based on demand and market trends',
      enabled: false,
      category: 'financial',
      icon: TrendingUp,
      stats: '+15% revenue potential',
      color: 'bg-green-500'
    },
    {
      id: 'occupancy-forecast',
      title: 'Occupancy Forecasting',
      description: 'Predict vacancy rates and optimize room allocation',
      enabled: true,
      category: 'analytics',
      icon: Brain,
      stats: '92% accuracy',
      color: 'bg-orange-500'
    },
    {
      id: 'expense-categorization',
      title: 'Auto-Expense Tracking',
      description: 'Automatically categorize and track all expenses',
      enabled: true,
      category: 'financial',
      icon: DollarSign,
      stats: '100+ expenses tracked',
      color: 'bg-green-500'
    },
    {
      id: 'tenant-screening',
      title: 'AI Tenant Screening',
      description: 'Automated credit check and risk assessment for applications',
      enabled: true,
      category: 'analytics',
      icon: Brain,
      stats: '3 applications analyzed',
      color: 'bg-orange-500'
    },
    {
      id: 'scheduled-messages',
      title: 'Scheduled Announcements',
      description: 'Auto-send announcements at optimal times for max engagement',
      enabled: false,
      category: 'communication',
      icon: Clock,
      stats: '65% higher open rate',
      color: 'bg-blue-500'
    },
    {
      id: 'maintenance-routing',
      title: 'Smart Request Routing',
      description: 'Auto-assign maintenance requests to appropriate technicians',
      enabled: true,
      category: 'maintenance',
      icon: Zap,
      stats: '40% faster resolution',
      color: 'bg-purple-500'
    }
  ]);

  const toggleAutomation = (id: string) => {
    setAutomations(prev =>
      prev.map(auto =>
        auto.id === id ? { ...auto, enabled: !auto.enabled } : auto
      )
    );
  };

  const categoryGroups = {
    communication: automations.filter(a => a.category === 'communication'),
    financial: automations.filter(a => a.category === 'financial'),
    maintenance: automations.filter(a => a.category === 'maintenance'),
    analytics: automations.filter(a => a.category === 'analytics')
  };

  const stats = {
    total: automations.length,
    enabled: automations.filter(a => a.enabled).length,
    timeSaved: '45 hours/month',
    costSaved: '$3,200/year'
  };

  return (
    <div>
      <div className="mb-6">
        <h2 className="text-gray-800 mb-1 flex items-center gap-2">
          <Sparkles className="w-6 h-6 text-purple-600" />
          AI Automation & Intelligence
        </h2>
        <p className="text-gray-600 text-sm">Configure AI-powered features to streamline your property management</p>
      </div>

      {/* Stats Overview */}
      <div className="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <Card className="p-4 bg-gradient-to-br from-purple-500 to-purple-600 text-white">
          <div className="flex items-center justify-between mb-2">
            <p className="text-sm opacity-90">Active Automations</p>
            <Zap className="w-5 h-5" />
          </div>
          <p className="text-2xl">{stats.enabled} / {stats.total}</p>
        </Card>
        <Card className="p-4 bg-gradient-to-br from-blue-500 to-blue-600 text-white">
          <div className="flex items-center justify-between mb-2">
            <p className="text-sm opacity-90">Time Saved</p>
            <Clock className="w-5 h-5" />
          </div>
          <p className="text-2xl">{stats.timeSaved}</p>
        </Card>
        <Card className="p-4 bg-gradient-to-br from-green-500 to-green-600 text-white">
          <div className="flex items-center justify-between mb-2">
            <p className="text-sm opacity-90">Cost Savings</p>
            <DollarSign className="w-5 h-5" />
          </div>
          <p className="text-2xl">{stats.costSaved}</p>
        </Card>
        <Card className="p-4 bg-gradient-to-br from-orange-500 to-orange-600 text-white">
          <div className="flex items-center justify-between mb-2">
            <p className="text-sm opacity-90">AI Accuracy</p>
            <Brain className="w-5 h-5" />
          </div>
          <p className="text-2xl">94%</p>
        </Card>
      </div>

      {/* Communication Automations */}
      <div className="mb-6">
        <h3 className="text-gray-800 mb-3 flex items-center gap-2">
          <MessageSquare className="w-5 h-5 text-blue-600" />
          Communication Automations
        </h3>
        <div className="grid grid-cols-1 lg:grid-cols-2 gap-4">
          {categoryGroups.communication.map((automation) => {
            const IconComponent = automation.icon;
            return (
              <Card key={automation.id} className="p-5 hover:shadow-lg transition-shadow">
                <div className="flex items-start justify-between mb-3">
                  <div className="flex items-start gap-3">
                    <div className={`${automation.color} rounded-lg p-2 text-white`}>
                      <IconComponent className="w-5 h-5" />
                    </div>
                    <div>
                      <h4 className="text-gray-900 mb-1">{automation.title}</h4>
                      <p className="text-sm text-gray-600">{automation.description}</p>
                      {automation.stats && (
                        <Badge className="mt-2 bg-gray-100 text-gray-700">{automation.stats}</Badge>
                      )}
                    </div>
                  </div>
                  <Switch
                    checked={automation.enabled}
                    onCheckedChange={() => toggleAutomation(automation.id)}
                  />
                </div>
              </Card>
            );
          })}
        </div>
      </div>

      {/* Financial Automations */}
      <div className="mb-6">
        <h3 className="text-gray-800 mb-3 flex items-center gap-2">
          <DollarSign className="w-5 h-5 text-green-600" />
          Financial Automations
        </h3>
        <div className="grid grid-cols-1 lg:grid-cols-2 gap-4">
          {categoryGroups.financial.map((automation) => {
            const IconComponent = automation.icon;
            return (
              <Card key={automation.id} className="p-5 hover:shadow-lg transition-shadow">
                <div className="flex items-start justify-between mb-3">
                  <div className="flex items-start gap-3">
                    <div className={`${automation.color} rounded-lg p-2 text-white`}>
                      <IconComponent className="w-5 h-5" />
                    </div>
                    <div>
                      <h4 className="text-gray-900 mb-1">{automation.title}</h4>
                      <p className="text-sm text-gray-600">{automation.description}</p>
                      {automation.stats && (
                        <Badge className="mt-2 bg-gray-100 text-gray-700">{automation.stats}</Badge>
                      )}
                    </div>
                  </div>
                  <Switch
                    checked={automation.enabled}
                    onCheckedChange={() => toggleAutomation(automation.id)}
                  />
                </div>
              </Card>
            );
          })}
        </div>
      </div>

      {/* Maintenance Automations */}
      <div className="mb-6">
        <h3 className="text-gray-800 mb-3 flex items-center gap-2">
          <Zap className="w-5 h-5 text-purple-600" />
          Maintenance Automations
        </h3>
        <div className="grid grid-cols-1 lg:grid-cols-2 gap-4">
          {categoryGroups.maintenance.map((automation) => {
            const IconComponent = automation.icon;
            return (
              <Card key={automation.id} className="p-5 hover:shadow-lg transition-shadow">
                <div className="flex items-start justify-between mb-3">
                  <div className="flex items-start gap-3">
                    <div className={`${automation.color} rounded-lg p-2 text-white`}>
                      <IconComponent className="w-5 h-5" />
                    </div>
                    <div>
                      <h4 className="text-gray-900 mb-1">{automation.title}</h4>
                      <p className="text-sm text-gray-600">{automation.description}</p>
                      {automation.stats && (
                        <Badge className="mt-2 bg-gray-100 text-gray-700">{automation.stats}</Badge>
                      )}
                    </div>
                  </div>
                  <Switch
                    checked={automation.enabled}
                    onCheckedChange={() => toggleAutomation(automation.id)}
                  />
                </div>
              </Card>
            );
          })}
        </div>
      </div>

      {/* Analytics & Intelligence */}
      <div className="mb-6">
        <h3 className="text-gray-800 mb-3 flex items-center gap-2">
          <Brain className="w-5 h-5 text-orange-600" />
          Analytics & Intelligence
        </h3>
        <div className="grid grid-cols-1 lg:grid-cols-2 gap-4">
          {categoryGroups.analytics.map((automation) => {
            const IconComponent = automation.icon;
            return (
              <Card key={automation.id} className="p-5 hover:shadow-lg transition-shadow">
                <div className="flex items-start justify-between mb-3">
                  <div className="flex items-start gap-3">
                    <div className={`${automation.color} rounded-lg p-2 text-white`}>
                      <IconComponent className="w-5 h-5" />
                    </div>
                    <div>
                      <h4 className="text-gray-900 mb-1">{automation.title}</h4>
                      <p className="text-sm text-gray-600">{automation.description}</p>
                      {automation.stats && (
                        <Badge className="mt-2 bg-gray-100 text-gray-700">{automation.stats}</Badge>
                      )}
                    </div>
                  </div>
                  <Switch
                    checked={automation.enabled}
                    onCheckedChange={() => toggleAutomation(automation.id)}
                  />
                </div>
              </Card>
            );
          })}
        </div>
      </div>

      {/* Configuration Options */}
      <Card className="p-6 bg-gradient-to-r from-purple-50 to-blue-50 border-2 border-purple-200">
        <div className="flex items-start gap-4">
          <div className="w-12 h-12 bg-gradient-to-br from-purple-600 to-blue-600 rounded-full flex items-center justify-center text-white flex-shrink-0">
            <Settings className="w-6 h-6" />
          </div>
          <div className="flex-1">
            <h4 className="text-gray-900 mb-2">Advanced AI Configuration</h4>
            <p className="text-gray-600 text-sm mb-4">
              Fine-tune AI behavior, set custom thresholds, and configure automation triggers to match your management style.
            </p>
            <Button variant="outline" className="gap-2">
              <Settings className="w-4 h-4" />
              Configure Advanced Settings
            </Button>
          </div>
        </div>
      </Card>
    </div>
  );
}
