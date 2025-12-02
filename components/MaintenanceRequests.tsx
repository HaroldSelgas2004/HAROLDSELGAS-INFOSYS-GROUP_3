import { Card, CardContent, CardHeader, CardTitle } from './ui/card';
import { Badge } from './ui/badge';
import { Button } from './ui/button';
import { AlertTriangle, Clock, CheckCircle, XCircle } from 'lucide-react';

interface MaintenanceRequest {
  id: string;
  tenant: string;
  room: string;
  issue: string;
  description: string;
  priority: 'High' | 'Medium' | 'Low';
  status: 'Pending' | 'In Progress' | 'Completed' | 'Rejected';
  date: string;
}

interface MaintenanceRequestsProps {
  preview?: boolean;
}

export function MaintenanceRequests({ preview = false }: MaintenanceRequestsProps) {
  const requests: MaintenanceRequest[] = [
    {
      id: '1',
      tenant: 'John Doe',
      room: '101',
      issue: 'Leaking Faucet',
      description: 'Kitchen faucet has been leaking for 2 days',
      priority: 'High',
      status: 'Pending',
      date: '2025-11-16',
    },
    {
      id: '2',
      tenant: 'Jane Smith',
      room: '103',
      issue: 'AC Not Working',
      description: 'Air conditioning stopped working yesterday',
      priority: 'High',
      status: 'In Progress',
      date: '2025-11-15',
    },
    {
      id: '3',
      tenant: 'Mike Johnson',
      room: '103',
      issue: 'Light Bulb Replacement',
      description: 'Bathroom light bulb needs replacement',
      priority: 'Low',
      status: 'Pending',
      date: '2025-11-14',
    },
    {
      id: '4',
      tenant: 'Sarah Wilson',
      room: '104',
      issue: 'Door Lock Issue',
      description: 'Main door lock is stuck',
      priority: 'Medium',
      status: 'Completed',
      date: '2025-11-10',
    },
    {
      id: '5',
      tenant: 'David Brown',
      room: '201',
      issue: 'Window Crack',
      description: 'Bedroom window has a small crack',
      priority: 'Medium',
      status: 'In Progress',
      date: '2025-11-12',
    },
  ];

  const displayRequests = preview ? requests.filter(r => r.status !== 'Completed').slice(0, 3) : requests;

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

  const getStatusColor = (status: string) => {
    switch (status) {
      case 'Pending':
        return 'bg-orange-500';
      case 'In Progress':
        return 'bg-blue-500';
      case 'Completed':
        return 'bg-green-500';
      case 'Rejected':
        return 'bg-red-500';
      default:
        return 'bg-gray-500';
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
      case 'Rejected':
        return XCircle;
      default:
        return Clock;
    }
  };

  return (
    <Card>
      <CardHeader>
        <CardTitle className="flex items-center gap-2">
          <AlertTriangle className="w-5 h-5" />
          Maintenance Requests
        </CardTitle>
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
                    <div className="flex items-center gap-2 mb-1">
                      <h4 className="text-gray-800">{request.issue}</h4>
                      <Badge className={getPriorityColor(request.priority)}>
                        {request.priority}
                      </Badge>
                    </div>
                    <p className="text-sm text-gray-600 mb-2">{request.description}</p>
                    <div className="flex items-center gap-4 text-sm text-gray-500">
                      <span>👤 {request.tenant}</span>
                      <span>🏠 Room {request.room}</span>
                      <span>📅 {request.date}</span>
                    </div>
                  </div>
                  <Badge className={`${getStatusColor(request.status)} text-white flex items-center gap-1`}>
                    <StatusIcon className="w-3 h-3" />
                    {request.status}
                  </Badge>
                </div>
                {!preview && request.status === 'Pending' && (
                  <div className="flex gap-2 mt-3 pt-3 border-t">
                    <Button size="sm" variant="default" className="flex-1">
                      Accept
                    </Button>
                    <Button size="sm" variant="outline" className="flex-1">
                      In Progress
                    </Button>
                    <Button size="sm" variant="outline" className="text-red-600">
                      Reject
                    </Button>
                  </div>
                )}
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
