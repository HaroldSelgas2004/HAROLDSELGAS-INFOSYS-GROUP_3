import { Card, CardContent, CardHeader, CardTitle } from './ui/card';
import { Badge } from './ui/badge';
import { Button } from './ui/button';
import { Bell } from 'lucide-react';

interface Announcement {
  id: string;
  title: string;
  message: string;
  date: string;
  priority: 'Normal' | 'Important' | 'Urgent';
  read: boolean;
}

interface TenantAnnouncementsProps {
  preview?: boolean;
}

export function TenantAnnouncements({ preview = false }: TenantAnnouncementsProps) {
  const announcements: Announcement[] = [
    {
      id: '1',
      title: 'Water Maintenance Schedule',
      message: 'Water will be temporarily shut off on December 20 from 9 AM to 3 PM for pipe maintenance. Please plan accordingly.',
      date: '2025-11-15',
      priority: 'Important',
      read: false,
    },
    {
      id: '2',
      title: 'Holiday Office Hours',
      message: 'The management office will be closed on December 25-26 for the holidays. Emergency contact: (555) 999-9999',
      date: '2025-11-10',
      priority: 'Normal',
      read: false,
    },
    {
      id: '3',
      title: 'Parking Policy Update',
      message: 'Starting January 1st, all vehicles must display a parking permit. Please register your vehicle at the office.',
      date: '2025-11-20',
      priority: 'Urgent',
      read: true,
    },
    {
      id: '4',
      title: 'Building Security Update',
      message: 'New security cameras have been installed in common areas for everyone\'s safety.',
      date: '2025-11-08',
      priority: 'Important',
      read: true,
    },
    {
      id: '5',
      title: 'Rent Payment Reminder',
      message: 'Friendly reminder that December rent is due on December 1st.',
      date: '2025-11-25',
      priority: 'Normal',
      read: true,
    },
  ];

  const displayAnnouncements = preview ? announcements.slice(0, 3) : announcements;

  const getPriorityColor = (priority: string) => {
    switch (priority) {
      case 'Urgent':
        return 'bg-red-100 text-red-800 border-red-300';
      case 'Important':
        return 'bg-orange-100 text-orange-800 border-orange-300';
      case 'Normal':
        return 'bg-blue-100 text-blue-800 border-blue-300';
      default:
        return 'bg-gray-100 text-gray-800 border-gray-300';
    }
  };

  return (
    <Card>
      <CardHeader>
        <CardTitle className="flex items-center gap-2">
          <Bell className="w-5 h-5" />
          Announcements
        </CardTitle>
      </CardHeader>
      <CardContent>
        <div className="space-y-3">
          {displayAnnouncements.map((announcement) => (
            <div
              key={announcement.id}
              className={`p-4 rounded-lg border-2 ${getPriorityColor(announcement.priority)} ${
                !announcement.read ? 'shadow-md' : 'opacity-75'
              }`}
            >
              <div className="flex items-start justify-between mb-2">
                <div className="flex items-center gap-2">
                  <h4 className="text-gray-800">{announcement.title}</h4>
                  {!announcement.read && (
                    <div className="w-2 h-2 bg-blue-600 rounded-full"></div>
                  )}
                </div>
                <Badge className={getPriorityColor(announcement.priority)}>
                  {announcement.priority}
                </Badge>
              </div>
              <p className="text-sm text-gray-700 mb-2">{announcement.message}</p>
              <p className="text-xs text-gray-500">📅 {announcement.date}</p>
            </div>
          ))}
        </div>
        {preview && (
          <Button variant="outline" className="w-full mt-4">
            View All Announcements ({announcements.length})
          </Button>
        )}
      </CardContent>
    </Card>
  );
}
