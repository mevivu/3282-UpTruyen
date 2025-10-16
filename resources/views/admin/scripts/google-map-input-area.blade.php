<script>
    var map, marker, autocomplete, infoWindow;
    var ipAddress = 'input[name=address]';
    var ipAddressDetail = 'input[name=address_detail]';
    var ipLat = "input[name=lat]";
    var ipLng = "input[name=lng]";
    var address = '';
    var addressDetail = '';
    var lat, lng;
    var radarCircle = null;

    function changeAddress(newValue) {
        address = newValue;
        $(document).trigger("mychangeAddressChanged");
    }

    function updateLocation(lat, lng) {
        if (lat && lng) {
            const userLocation = {
                lat: parseFloat(lat),
                lng: parseFloat(lng)
            };
            marker.setPosition(userLocation);
            map.setCenter(userLocation);
            map.setZoom(10);
            changeAddress($(ipAddress).val());
            window.lat = parseFloat(lat);
            window.lng = parseFloat(lng);
            drawRadarCircle(userLocation);
        }
    }

    function drawRadarCircle(center) {
        const radiusKm = parseFloat($('#radius').val()) || 0; // Default to 1km if invalid
        if (!radiusKm) {
            window.showToastify('warning', 'Cảnh báo',
                'Vui lòng nhập bán kính trước khi chọn điểm trên bản đồ để có thể hiện phạm vi hoạt động một cách rõ ràng.',
                10000
            );
            return;
        }
        const radiusMeters = radiusKm * 1000; // Convert km to meters

        // Remove existing radar circle if present
        if (radarCircle) {
            radarCircle.setMap(null);
        }

        // Create new radar circle
        radarCircle = new google.maps.Circle({
            map: map,
            center: center,
            radius: radiusMeters,
            strokeColor: '#00CED1',
            strokeOpacity: 0.8,
            strokeWeight: 2,
            fillColor: '#00CED1',
            fillOpacity: 0.35
        });

        // Animate the radar circle (pulse effect)
        let scale = 1;
        const animationInterval = setInterval(() => {
            scale = scale === 1 ? 1.05 : 1; // Toggle between 1 and 1.05 scale
            radarCircle.setRadius(radiusMeters * scale);
            radarCircle.setOptions({
                strokeOpacity: scale === 1 ? 0.8 : 0.6,
                fillOpacity: scale === 1 ? 0.35 : 0.2
            });
        }, 1000); // Pulse every 1 second

        // Stop animation after 5 seconds to optimize performance
        setTimeout(() => {
            clearInterval(animationInterval);
            radarCircle.setRadius(radiusMeters); // Reset to original size
            radarCircle.setOptions({
                strokeOpacity: 0.8,
                fillOpacity: 0.35
            });
        }, 5000);
    }

    function initMap() {
        const mapDiv = document.getElementById('showMap');
        if (!mapDiv) {
            console.error('Map container element not found');
            return;
        }

        map = new google.maps.Map(mapDiv, {
            center: {
                lat: 10.762622,
                lng: 106.660172
            },
            zoom: 12,
            gestureHandling: "cooperative"
        });

        infoWindow = new google.maps.InfoWindow();

        marker = new google.maps.Marker({
            map: map,
            draggable: true
        });

        // Restrict autocomplete to Vietnam
        const vietnamBounds = new google.maps.LatLngBounds(
            new google.maps.LatLng(8.19, 102.144),
            new google.maps.LatLng(23.393395, 109.464582)
        );
        autocomplete = new google.maps.places.Autocomplete(document.getElementById('pickPlace'), {
            bounds: vietnamBounds,
            componentRestrictions: {
                country: 'vn'
            }
        });

        // Autocomplete place changed
        autocomplete.addListener('place_changed', () => {
            const place = autocomplete.getPlace();
            if (!place.geometry) {
                msgError(window.__trans('Không tìm thấy địa điểm:') + " '" + place.name + "'");
                return;
            }

            if (place.geometry.viewport) {
                map.fitBounds(place.geometry.viewport);
            } else {
                map.setCenter(place.geometry.location);
                map.setZoom(10);
            }

            marker.setPosition(place.geometry.location);
            lat = place.geometry.location.lat();
            lng = place.geometry.location.lng();
            changeAddress(place.formatted_address);
            drawRadarCircle(place.geometry.location);
            $('#pickPlace').val('');
        });

        // Marker dragend event
        marker.addListener('dragend', () => {
            const newPosition = marker.getPosition();
            const request = {
                location: newPosition,
                radius: '20',
                language: 'vi'
            };
            const service = new google.maps.places.PlacesService(map);

            service.nearbySearch(request, (results, status) => {
                if (status === google.maps.places.PlacesServiceStatus.OK && results[0]) {
                    const placeDetailsRequest = {
                        placeId: results[0].place_id
                    };
                    service.getDetails(placeDetailsRequest, (place, status) => {
                        if (status === google.maps.places.PlacesServiceStatus.OK) {
                            lat = newPosition.lat();
                            lng = newPosition.lng();
                            changeAddress(place.formatted_address);
                            drawRadarCircle(newPosition);
                        }
                    });
                }
            });
        });

        // Map click event to place marker and draw radar
        map.addListener('click', (event) => {
            const newPosition = event.latLng;
            marker.setPosition(newPosition);
            map.setCenter(newPosition);
            map.setZoom(10);

            const request = {
                location: newPosition,
                radius: '20',
                language: 'vi'
            };
            const service = new google.maps.places.PlacesService(map);

            service.nearbySearch(request, (results, status) => {
                if (status === google.maps.places.PlacesServiceStatus.OK && results[0]) {
                    const placeDetailsRequest = {
                        placeId: results[0].place_id
                    };
                    service.getDetails(placeDetailsRequest, (place, status) => {
                        if (status === google.maps.places.PlacesServiceStatus.OK) {
                            lat = newPosition.lat();
                            lng = newPosition.lng();
                            changeAddress(place.formatted_address);
                            drawRadarCircle(newPosition);
                        }
                    });
                }
            });
        });

        // Geolocation
        document.getElementById('getCurrentLocation').addEventListener('click', () => {
            if (navigator.geolocation) {
                $("#getCurrentLocation .spinner-border").show();
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        const userLocation = {
                            lat: position.coords.latitude,
                            lng: position.coords.longitude
                        };
                        marker.setPosition(userLocation);
                        map.setCenter(userLocation);
                        map.setZoom(10);

                        const request = {
                            location: userLocation,
                            radius: '20',
                            language: 'vi'
                        };
                        const service = new google.maps.places.PlacesService(map);

                        service.nearbySearch(request, (results, status) => {
                            if (status === google.maps.places.PlacesServiceStatus.OK && results[
                                    0]) {
                                const placeDetailsRequest = {
                                    placeId: results[0].place_id
                                };
                                service.getDetails(placeDetailsRequest, (place, status) => {
                                    if (status === google.maps.places.PlacesServiceStatus
                                        .OK) {
                                        lat = userLocation.lat;
                                        lng = userLocation.lng;
                                        changeAddress(place.formatted_address);
                                        $(ipAddress).val(address);
                                        $(ipLat).val(lat);
                                        $(ipLng).val(lng);
                                        $(document).trigger("mychangeAddressChanged");
                                        drawRadarCircle(userLocation);
                                        $("#getCurrentLocation .spinner-border").hide();
                                        $(ipAddress).removeAttr('readonly');
                                    }
                                });
                            }
                        });
                    },
                    () => {
                        $("#getCurrentLocation .spinner-border").hide();
                        handleLocationError(true, infoWindow, map.getCenter());
                    }, {
                        enableHighAccuracy: true,
                        maximumAge: 0
                    }
                );
            } else {
                msgError(window.__trans('Trình duyệt không hỗ trợ lấy vị trí.'));
                $("#getCurrentLocation .spinner-border").hide();
            }
        });

        function handleLocationError(browserHasGeolocation, infoWindow, pos) {
            infoWindow.setPosition(pos);
            infoWindow.setContent(
                browserHasGeolocation ?
                'Error: The Geolocation service failed.' :
                'Error: Your browser doesn\'t support geolocation.'
            );
        }

        // Initialize location if lat/lng inputs have values
        $(document).ready(() => {
            const latVal = $(ipLat).val();
            const lngVal = $(ipLng).val();
            const addressVal = $(ipAddress).val();
            if (latVal && lngVal) {
                updateLocation(latVal, lngVal);
                if (addressVal) {
                    changeAddress(addressVal);
                    drawRadarCircle({
                        lat: parseFloat(latVal),
                        lng: parseFloat(lngVal)
                    });
                }
            }
        });

        // Event handlers for address inputs and modal
        $(document).on('click', '#openModalPickAddress', (e) => {
            ipAddress = $(e.currentTarget).data('input');
            ipAddressDetail = $(e.currentTarget).data('address-detail');
            ipLat = $(e.currentTarget).data('lat');
            ipLng = $(e.currentTarget).data('lng');
            $("#pickAddressDetail").val($(ipAddressDetail).val());
            addressDetail = $(ipAddressDetail).val();
        });

        $(document).on('change', '#pickAddressDetail', (e) => {
            addressDetail = $(e.currentTarget).val();
        });

        $(document).on('change', ipAddress, (e) => {
            changeAddress($(e.currentTarget).val());
            drawRadarCircle(marker.getPosition()); // Draw radar on address change
        });

        $(document).on("mychangeAddressChanged", () => {
            $("#pickedAddress .show-text").text(address);
        });

        $(document).on('click', '#confirmPickAddress', () => {
            $(ipAddress).val(address);
            $(ipLat).val(lat);
            $(ipLng).val(lng);
            $(ipAddressDetail).val(addressDetail);
            $("#pickPlace").val('');
        });

        $(".cancel-pick-address").click(() => {
            if ($(ipLat).val() && $(ipLng).val()) {
                updateLocation($(ipLat).val(), $(ipLng).val());
            } else {
                changeAddress('');
            }
        });

        $(document).on('change', '#radius', function() {
            if (marker && marker.getPosition()) {
                drawRadarCircle(marker.getPosition());
            }
        });
    }
</script>
