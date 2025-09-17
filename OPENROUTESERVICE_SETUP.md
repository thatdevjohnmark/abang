# 🗺️ OpenRouteService Integration Setup

## 📋 Overview
The dispatch route creation page now includes an interactive map with OpenRouteService integration for:
- **Origin/Destination Pinning** - Click to set route points
- **Route Calculation** - Get accurate distances and travel times
- **Reverse Geocoding** - Convert coordinates to addresses
- **Visual Route Display** - See the calculated route on the map

## 🔑 API Key Setup

### 1. Get OpenRouteService API Key
1. Visit [OpenRouteService](https://openrouteservice.org/)
2. Sign up for a free account
3. Get your API key from the dashboard

### 2. Add to Environment Variables
Add this line to your `.env` file:

```env
# OpenRouteService API Key
OPENROUTESERVICE_KEY=your-api-key-here
```

### 3. Alternative Environment Variable
The system also supports the legacy `ORS_KEY` variable:

```env
# Alternative (legacy) OpenRouteService API Key
ORS_KEY=your-api-key-here
```

## 🚀 Features

### Interactive Map
- **Leaflet.js** integration for smooth map interactions
- **OpenStreetMap** tiles for detailed map display
- **Custom markers** for origin (green) and destination (red)

### Route Calculation
- **Directions API** integration for accurate routing
- **Distance calculation** in kilometers
- **Travel time estimation** in minutes
- **Visual route display** with blue route line

### Reverse Geocoding
- **Address lookup** for pinned locations
- **Popup tooltips** showing full addresses
- **Automatic form population** with coordinates

## 🎯 Usage Instructions

1. **Set Origin**: Click anywhere on the map to place the green origin marker
2. **Set Destination**: Click again to place the red destination marker
3. **Calculate Route**: Click "Calculate Route" button to get directions
4. **View Results**: See distance, duration, and route on the map
5. **Clear Map**: Use "Clear" button to reset and start over

## 🔧 Technical Details

### Map Configuration
- **Default Center**: Manila, Philippines (14.5995, 120.9842)
- **Zoom Level**: 13 (city level)
- **Map Provider**: OpenStreetMap

### API Endpoints Used
- **Directions**: `https://api.openrouteservice.org/v2/directions/driving-car`
- **Reverse Geocoding**: `https://api.openrouteservice.org/geocode/reverse`

### Form Integration
The map automatically populates these hidden form fields:
- `origin_lat` / `origin_lng` - Origin coordinates
- `destination_lat` / `destination_lng` - Destination coordinates
- `calculated_distance` - Route distance in km
- `calculated_duration` - Route duration in minutes

## 🛠️ Customization

### Change Default Map Center
Edit the `defaultCenter` variable in the JavaScript:

```javascript
const defaultCenter = [your_latitude, your_longitude];
```

### Modify Map Styling
Update the CSS in the `<style>` section to change:
- Marker colors
- Route line styling
- Map container appearance

### Add More Transport Modes
The OpenRouteService API supports multiple transport modes:
- `driving-car` (current)
- `cycling-regular`
- `foot-walking`
- `public-transport`

## 🐛 Troubleshooting

### Map Not Loading
1. Check if Leaflet.js is loading properly
2. Verify internet connection
3. Check browser console for errors

### API Errors
1. Verify API key is correct in `.env`
2. Check API key permissions
3. Ensure you haven't exceeded rate limits

### Route Calculation Fails
1. Check if both origin and destination are set
2. Verify coordinates are valid
3. Check network connectivity

## 📊 API Limits

### Free Tier Limits
- **2,500 requests/day**
- **40 requests/minute**
- **Perfect for development and small applications**

### Upgrade Options
- **Standard**: $49/month for 100,000 requests
- **Professional**: $199/month for 500,000 requests
- **Enterprise**: Custom pricing for unlimited requests

## 🔗 Useful Links

- [OpenRouteService Documentation](https://openrouteservice.org/dev/#/api-docs)
- [Leaflet.js Documentation](https://leafletjs.com/)
- [OpenStreetMap](https://www.openstreetmap.org/)

---

**Note**: Make sure to keep your API key secure and never commit it to version control!
