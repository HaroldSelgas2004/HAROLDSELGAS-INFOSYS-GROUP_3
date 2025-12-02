import { useState } from 'react';
import { Card, CardContent, CardHeader, CardTitle } from './ui/card';
import { Badge } from './ui/badge';
import { Button } from './ui/button';
import { Dialog, DialogContent, DialogHeader, DialogTitle, DialogTrigger, DialogDescription } from './ui/dialog';
import { Input } from './ui/input';
import { Label } from './ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from './ui/select';
import { Home, Users, DollarSign, Calendar, MapPin, Plus, Edit, Trash2, Eye } from 'lucide-react';

interface Room {
  id: string;
  number: string;
  type: 'Solo' | 'Duo' | 'Squad';
  floor: number;
  capacity: number;
  occupied: number;
  rent: number;
  status: 'Available' | 'Occupied' | 'Maintenance';
  tenant?: string;
}

interface RoomManagementProps {
  preview?: boolean;
}

export function RoomManagement({ preview = false }: RoomManagementProps) {
  const [selectedType, setSelectedType] = useState<string>('all');
  const [isAddRoomOpen, setIsAddRoomOpen] = useState(false);
  const [selectedRoom, setSelectedRoom] = useState<Room | null>(null);

  const rooms: Room[] = [
    { id: '1', number: '101', type: 'Solo', floor: 1, capacity: 1, occupied: 1, rent: 450, status: 'Occupied', tenant: 'John Doe' },
    { id: '2', number: '102', type: 'Solo', floor: 1, capacity: 1, occupied: 0, rent: 450, status: 'Available' },
    { id: '3', number: '103', type: 'Duo', floor: 1, capacity: 2, occupied: 2, rent: 750, status: 'Occupied', tenant: 'Jane Smith, Mike Johnson' },
    { id: '4', number: '104', type: 'Duo', floor: 1, capacity: 2, occupied: 1, rent: 750, status: 'Occupied', tenant: 'Sarah Wilson' },
    { id: '5', number: '201', type: 'Squad', floor: 2, capacity: 4, occupied: 4, rent: 1200, status: 'Occupied', tenant: '4 Tenants' },
    { id: '6', number: '202', type: 'Solo', floor: 2, capacity: 1, occupied: 0, rent: 450, status: 'Maintenance' },
    { id: '7', number: '203', type: 'Duo', floor: 2, capacity: 2, occupied: 0, rent: 750, status: 'Available' },
    { id: '8', number: '204', type: 'Squad', floor: 2, capacity: 4, occupied: 3, rent: 1200, status: 'Occupied', tenant: '3 Tenants' },
  ];

  const filteredRooms = selectedType === 'all' 
    ? rooms 
    : rooms.filter(room => room.type.toLowerCase() === selectedType);

  const displayRooms = preview ? filteredRooms.slice(0, 6) : filteredRooms;

  const getStatusColor = (status: string) => {
    switch (status) {
      case 'Available':
        return 'bg-green-500';
      case 'Occupied':
        return 'bg-blue-500';
      case 'Maintenance':
        return 'bg-orange-500';
      default:
        return 'bg-gray-500';
    }
  };

  const getTypeColor = (type: string) => {
    switch (type) {
      case 'Solo':
        return 'bg-cyan-100 text-cyan-800';
      case 'Duo':
        return 'bg-green-100 text-green-800';
      case 'Squad':
        return 'bg-purple-100 text-purple-800';
      default:
        return 'bg-gray-100 text-gray-800';
    }
  };

  return (
    <Card>
      <CardHeader>
        <div className="flex items-center justify-between">
          <CardTitle className="flex items-center gap-2">
            <Home className="w-5 h-5" />
            Room Management
          </CardTitle>
          {!preview && (
            <Dialog open={isAddRoomOpen} onOpenChange={setIsAddRoomOpen}>
              <DialogTrigger asChild>
                <Button size="sm" className="gap-2">
                  <Plus className="w-4 h-4" />
                  Add Room
                </Button>
              </DialogTrigger>
              <DialogContent>
                <DialogHeader>
                  <DialogTitle>Add New Room</DialogTitle>
                  <DialogDescription>
                    Add a new room to your boarding house inventory.
                  </DialogDescription>
                </DialogHeader>
                <div className="space-y-4 py-4">
                  <div className="space-y-2">
                    <Label>Room Number</Label>
                    <Input placeholder="e.g., 105" />
                  </div>
                  <div className="space-y-2">
                    <Label>Room Type</Label>
                    <Select>
                      <SelectTrigger>
                        <SelectValue placeholder="Select type" />
                      </SelectTrigger>
                      <SelectContent>
                        <SelectItem value="solo">Solo</SelectItem>
                        <SelectItem value="duo">Duo</SelectItem>
                        <SelectItem value="squad">Squad</SelectItem>
                      </SelectContent>
                    </Select>
                  </div>
                  <div className="grid grid-cols-2 gap-4">
                    <div className="space-y-2">
                      <Label>Floor</Label>
                      <Input type="number" placeholder="1" />
                    </div>
                    <div className="space-y-2">
                      <Label>Capacity</Label>
                      <Input type="number" placeholder="1" />
                    </div>
                  </div>
                  <div className="space-y-2">
                    <Label>Monthly Rent</Label>
                    <Input type="number" placeholder="450" />
                  </div>
                  <Button className="w-full">Add Room</Button>
                </div>
              </DialogContent>
            </Dialog>
          )}
        </div>
        {!preview && (
          <div className="flex gap-2 mt-4">
            <Button
              variant={selectedType === 'all' ? 'default' : 'outline'}
              size="sm"
              onClick={() => setSelectedType('all')}
            >
              All Rooms
            </Button>
            <Button
              variant={selectedType === 'solo' ? 'default' : 'outline'}
              size="sm"
              onClick={() => setSelectedType('solo')}
            >
              Solo
            </Button>
            <Button
              variant={selectedType === 'duo' ? 'default' : 'outline'}
              size="sm"
              onClick={() => setSelectedType('duo')}
            >
              Duo
            </Button>
            <Button
              variant={selectedType === 'squad' ? 'default' : 'outline'}
              size="sm"
              onClick={() => setSelectedType('squad')}
            >
              Squad
            </Button>
          </div>
        )}
      </CardHeader>
      <CardContent>
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
          {displayRooms.map((room) => (
            <div
              key={room.id}
              className="border border-gray-200 rounded-lg p-4 hover:shadow-lg transition-shadow cursor-pointer"
            >
              <div className="flex items-center justify-between mb-3">
                <div className="flex items-center gap-2">
                  <div className="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <Home className="w-5 h-5 text-blue-600" />
                  </div>
                  <div>
                    <p className="text-gray-800">Room {room.number}</p>
                    <Badge className={`${getTypeColor(room.type)} text-xs`}>{room.type}</Badge>
                  </div>
                </div>
                <Badge className={`${getStatusColor(room.status)} text-white`}>
                  {room.status}
                </Badge>
              </div>

              <div className="space-y-2 mb-4">
                <div className="flex items-center justify-between text-sm">
                  <span className="text-gray-600 flex items-center gap-1">
                    <MapPin className="w-4 h-4" />
                    Floor {room.floor}
                  </span>
                  <span className="text-gray-600 flex items-center gap-1">
                    <Users className="w-4 h-4" />
                    {room.occupied}/{room.capacity}
                  </span>
                </div>
                <div className="flex items-center justify-between text-sm">
                  <span className="text-gray-600 flex items-center gap-1">
                    <DollarSign className="w-4 h-4" />
                    ${room.rent}/month
                  </span>
                </div>
                {room.tenant && (
                  <div className="text-sm text-gray-600 mt-2 pt-2 border-t">
                    <p className="truncate">👤 {room.tenant}</p>
                  </div>
                )}
              </div>

              {!preview && (
                <div className="flex gap-2">
                  <Button variant="outline" size="sm" className="flex-1 gap-1">
                    <Eye className="w-3 h-3" />
                    View
                  </Button>
                  <Button variant="outline" size="sm" className="gap-1">
                    <Edit className="w-3 h-3" />
                  </Button>
                  <Button variant="outline" size="sm" className="gap-1 text-red-600 hover:text-red-700">
                    <Trash2 className="w-3 h-3" />
                  </Button>
                </div>
              )}
            </div>
          ))}
        </div>
        {preview && (
          <Button variant="outline" className="w-full mt-4">
            View All Rooms ({rooms.length})
          </Button>
        )}
      </CardContent>
    </Card>
  );
}