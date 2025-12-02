import { useState } from 'react';
import { Card, CardContent, CardHeader, CardTitle } from './ui/card';
import { Button } from './ui/button';
import { Dialog, DialogContent, DialogHeader, DialogTitle, DialogTrigger, DialogDescription } from './ui/dialog';
import { Input } from './ui/input';
import { Label } from './ui/label';
import { Textarea } from './ui/textarea';
import { Bell, Plus, Trash2, Edit, Send } from 'lucide-react';
import { Badge } from './ui/badge';

interface Announcement {
  id: string;
  title: string;
  message: string;
  date: string;
  priority: 'Normal' | 'Important' | 'Urgent';
  sentTo: 'All' | 'Specific';
}

export function AnnouncementManager() {
  const [isAddAnnouncementOpen, setIsAddAnnouncementOpen] = useState(false);

  const announcements: Announcement[] = [
    {
      id: '1',
      title: 'Water Maintenance Schedule',
      message: 'Water will be temporarily shut off on December 20 from 9 AM to 3 PM for pipe maintenance.',
      date: '2025-11-15',
      priority: 'Important',
      sentTo: 'All',
    },
    {
      id: '2',
      title: 'Holiday Office Hours',
      message: 'The management office will be closed on December 25-26 for the holidays. Emergency contact: (555) 999-9999',
      date: '2025-11-10',
      priority: 'Normal',
      sentTo: 'All',
    },
    {
      id: '3',
      title: 'Rent Payment Reminder',
      message: 'Friendly reminder that December rent is due on December 1st. Please ensure timely payment to avoid late fees.',
      date: '2025-11-25',
      priority: 'Normal',
      sentTo: 'All',
    },
    {
      id: '4',
      title: 'Building Security Update',
      message: 'New security cameras have been installed in common areas for everyone\'s safety. Your privacy is respected.',
      date: '2025-11-08',
      priority: 'Important',
      sentTo: 'All',
    },
    {
      id: '5',
      title: 'Parking Policy Update',
      message: 'Starting January 1st, all vehicles must display a parking permit. Please register your vehicle at the office.',
      date: '2025-11-20',
      priority: 'Urgent',
      sentTo: 'All',
    },
  ];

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
    <div className="space-y-6">
      <div className="flex items-center justify-between">
        <div>
          <h2 className="text-gray-800 mb-1">Announcement Management</h2>
          <p className="text-sm text-gray-600">Create and manage announcements for your tenants</p>
        </div>
        <Dialog open={isAddAnnouncementOpen} onOpenChange={setIsAddAnnouncementOpen}>
          <DialogTrigger asChild>
            <Button className="gap-2">
              <Plus className="w-4 h-4" />
              New Announcement
            </Button>
          </DialogTrigger>
          <DialogContent className="max-w-2xl">
            <DialogHeader>
              <DialogTitle>Create New Announcement</DialogTitle>
              <DialogDescription>
                Send an important announcement to all tenants.
              </DialogDescription>
            </DialogHeader>
            <div className="space-y-4 py-4">
              <div className="space-y-2">
                <Label>Title</Label>
                <Input placeholder="Enter announcement title" />
              </div>
              <div className="space-y-2">
                <Label>Message</Label>
                <Textarea placeholder="Enter announcement message..." rows={5} />
              </div>
              <div className="grid grid-cols-2 gap-4">
                <div className="space-y-2">
                  <Label>Priority</Label>
                  <select className="w-full border border-gray-300 rounded-md p-2">
                    <option value="normal">Normal</option>
                    <option value="important">Important</option>
                    <option value="urgent">Urgent</option>
                  </select>
                </div>
                <div className="space-y-2">
                  <Label>Send To</Label>
                  <select className="w-full border border-gray-300 rounded-md p-2">
                    <option value="all">All Tenants</option>
                    <option value="specific">Specific Rooms</option>
                  </select>
                </div>
              </div>
              <Button className="w-full gap-2">
                <Send className="w-4 h-4" />
                Send Announcement
              </Button>
            </div>
          </DialogContent>
        </Dialog>
      </div>

      {/* Statistics */}
      <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
        <Card>
          <CardContent className="pt-6">
            <div className="text-center">
              <p className="text-3xl text-gray-800 mb-1">{announcements.length}</p>
              <p className="text-sm text-gray-600">Total Announcements</p>
            </div>
          </CardContent>
        </Card>
        <Card>
          <CardContent className="pt-6">
            <div className="text-center">
              <p className="text-3xl text-orange-600 mb-1">
                {announcements.filter(a => a.priority === 'Important').length}
              </p>
              <p className="text-sm text-gray-600">Important</p>
            </div>
          </CardContent>
        </Card>
        <Card>
          <CardContent className="pt-6">
            <div className="text-center">
              <p className="text-3xl text-red-600 mb-1">
                {announcements.filter(a => a.priority === 'Urgent').length}
              </p>
              <p className="text-sm text-gray-600">Urgent</p>
            </div>
          </CardContent>
        </Card>
      </div>

      {/* Announcements List */}
      <Card>
        <CardHeader>
          <CardTitle className="flex items-center gap-2">
            <Bell className="w-5 h-5" />
            Recent Announcements
          </CardTitle>
        </CardHeader>
        <CardContent>
          <div className="space-y-4">
            {announcements.map((announcement) => (
              <div
                key={announcement.id}
                className={`border-2 rounded-lg p-4 ${getPriorityColor(announcement.priority)}`}
              >
                <div className="flex items-start justify-between mb-3">
                  <div className="flex-1">
                    <div className="flex items-center gap-2 mb-2">
                      <h4 className="text-gray-800">{announcement.title}</h4>
                      <Badge className={getPriorityColor(announcement.priority)}>
                        {announcement.priority}
                      </Badge>
                    </div>
                    <p className="text-sm text-gray-700 mb-3">{announcement.message}</p>
                    <div className="flex items-center gap-4 text-xs text-gray-600">
                      <span>📅 {announcement.date}</span>
                      <span>👥 Sent to: {announcement.sentTo}</span>
                    </div>
                  </div>
                  <div className="flex gap-2">
                    <Button variant="ghost" size="sm" className="h-8 w-8 p-0">
                      <Edit className="w-4 h-4" />
                    </Button>
                    <Button variant="ghost" size="sm" className="h-8 w-8 p-0 text-red-600 hover:text-red-700">
                      <Trash2 className="w-4 h-4" />
                    </Button>
                  </div>
                </div>
              </div>
            ))}
          </div>
        </CardContent>
      </Card>
    </div>
  );
}