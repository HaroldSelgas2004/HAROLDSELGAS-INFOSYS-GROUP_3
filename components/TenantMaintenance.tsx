import { useState } from 'react';
import { Card, CardContent, CardHeader, CardTitle } from './ui/card';
import { Badge } from './ui/badge';
import { Button } from './ui/button';
import { Dialog, DialogContent, DialogHeader, DialogTitle, DialogTrigger, DialogDescription } from './ui/dialog';
import { Input } from './ui/input';
import { Label } from './ui/label';
import { Textarea } from './ui/textarea';
import { FileText, Plus, Clock, CheckCircle, AlertTriangle } from 'lucide-react';

interface MaintenanceRequest {
  id: string;
  issue: string;
  description: string;
  priority: 'High' | 'Medium' | 'Low';
  status: 'Pending' | 'In Progress' | 'Completed';
  dateSubmitted: string;
  dateCompleted?: string;
}

interface TenantMaintenanceProps {
  preview?: boolean;
}

export function TenantMaintenance({ preview = false }: TenantMaintenanceProps) {
  const [isRequestModalOpen, setIsRequestModalOpen] = useState(false);

  const requests: MaintenanceRequest[] = [
    {
      id: '1',
      issue: 'Leaking Faucet',
      description: 'Kitchen faucet has been leaking for 2 days',
      priority: 'High',
      status: 'In Progress',
      dateSubmitted: '2025-11-16',
    },
    {
      id: '2',
      issue: 'Light Bulb Replacement',
      description: 'Bedroom light bulb needs replacement',
      priority: 'Low',
      status: 'Pending',
      dateSubmitted: '2025-11-14',
    },
    {
      id: '3',
      issue: 'Door Lock Issue',
      description: 'Main door lock was stuck, now fixed',
      priority: 'Medium',
      status: 'Completed',
      dateSubmitted: '2025-11-10',
      dateCompleted: '2025-11-12',
    },
    {
      id: '4',
      issue: 'AC Filter Cleaning',
      description: 'AC filter needs cleaning or replacement',
      priority: 'Medium',
      status: 'Completed',
      dateSubmitted: '2025-10-28',
      dateCompleted: '2025-10-30',
    },
  ];

  const displayRequests = preview ? requests.slice(0, 3) : requests;

  const getPriorityColor = (priority: string) => {
    switch (priority) {
      case 'High':
        return 'bg-red-100 text-red-800';
      case 'Medium':
        return 'bg-yellow-100 text-yellow-800';
      case 'Low':
        return 'bg-green-100 text-green-800';
      default:
        return 'bg-gray-100 text-gray-800';
    }
  };

  const getStatusIcon = (status: string) => {
    switch (status) {
      case 'Pending':
        return Clock;
      case 'In Progress':
        return AlertTriangle;
      case 'Completed':
        return CheckCircle;
      default:
        return Clock;
    }
  };

  const getStatusColor = (status: string) => {
    switch (status) {
      case 'Pending':
        return 'bg-orange-500';
      case 'In Progress':
        return 'bg-blue-500';
      case 'Completed':
        return 'bg-green-500';
      default:
        return 'bg-gray-500';
    }
  };

  return (
    <Card>
      <CardHeader>
        <div className="flex items-center justify-between">
          <CardTitle className="flex items-center gap-2">
            <FileText className="w-5 h-5" />
            Maintenance Requests
          </CardTitle>
          <Dialog open={isRequestModalOpen} onOpenChange={setIsRequestModalOpen}>
            <DialogTrigger asChild>
              <Button size="sm" className="gap-2">
                <Plus className="w-4 h-4" />
                New Request
              </Button>
            </DialogTrigger>
            <DialogContent>
              <DialogHeader>
                <DialogTitle>Submit Maintenance Request</DialogTitle>
                <DialogDescription>
                  Report any maintenance issues in your room or common areas.
                </DialogDescription>
              </DialogHeader>
              <div className="space-y-4 py-4">
                <div className="space-y-2">
                  <Label>Issue Title</Label>
                  <Input placeholder="e.g., Leaking Faucet" />
                </div>
                <div className="space-y-2">
                  <Label>Description</Label>
                  <Textarea 
                    placeholder="Please describe the issue in detail..." 
                    rows={4}
                  />
                </div>
                <div className="space-y-2">
                  <Label>Priority Level</Label>
                  <select className="w-full border border-gray-300 rounded-md p-2">
                    <option value="low">Low - Can wait</option>
                    <option value="medium">Medium - Should be fixed soon</option>
                    <option value="high">High - Urgent attention needed</option>
                  </select>
                </div>
                <div className="space-y-2">
                  <Label>Upload Photos (Optional)</Label>
                  <Input type="file" accept="image/*" multiple />
                  <p className="text-xs text-gray-500">Upload photos to help us understand the issue better</p>
                </div>
                <Button className="w-full">Submit Request</Button>
              </div>
            </DialogContent>
          </Dialog>
        </div>
      </CardHeader>
      <CardContent>
        <div className="space-y-3">
          {displayRequests.map((request) => {
            const StatusIcon = getStatusIcon(request.status);
            return (
              <div
                key={request.id}
                className="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow"
              >
                <div className="flex items-start justify-between mb-3">
                  <div className="flex-1">
                    <div className="flex items-center gap-2 mb-2">
                      <h4 className="text-gray-800">{request.issue}</h4>
                      <Badge className={getPriorityColor(request.priority)}>
                        {request.priority}
                      </Badge>
                    </div>
                    <p className="text-sm text-gray-600 mb-2">{request.description}</p>
                    <div className="flex items-center gap-3 text-sm text-gray-500">
                      <span>📅 Submitted: {request.dateSubmitted}</span>
                      {request.dateCompleted && (
                        <span>• ✅ Completed: {request.dateCompleted}</span>
                      )}
                    </div>
                  </div>
                  <Badge className={`${getStatusColor(request.status)} text-white flex items-center gap-1`}>
                    <StatusIcon className="w-3 h-3" />
                    {request.status}
                  </Badge>
                </div>
              </div>
            );
          })}
        </div>
        {preview && (
          <Button variant="outline" className="w-full mt-4">
            View All Requests ({requests.length})
          </Button>
        )}
      </CardContent>
    </Card>
  );
}