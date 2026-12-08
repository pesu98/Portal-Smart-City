/* Illustrative demo locations only; not official MBIP or OneMAP data. */
window.ONE_MAP_EXPLORER_DATA = {
  center: [1.435, 103.625],
  zoom: 11,
  tileUrl: 'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
  categories: [
    { id: 'parks', label: 'Parks & Recreation', color: '#118b70' },
    { id: 'public-facilities', label: 'Public Facilities', color: '#2469c7' },
    { id: 'tourism', label: 'Tourism & Attractions', color: '#c77a12' },
    { id: 'community', label: 'Community Facilities', color: '#7452bd' }
  ],
  locations: [
    { id: 'sireh-park', name: 'Sireh Park', category: 'parks', lat: 1.4636, lng: 103.6437, area: 'Nusa Idaman', description: 'Illustrative park location for exploring green and recreational spaces.' },
    { id: 'puteri-harbour-promenade', name: 'Puteri Harbour Promenade', category: 'parks', lat: 1.4185, lng: 103.6570, area: 'Puteri Harbour', description: 'Illustrative waterfront recreation point along the Puteri Harbour area.' },
    { id: 'medini-green-park', name: 'Medini Green Park', category: 'parks', lat: 1.4290, lng: 103.6252, area: 'Medini', description: 'Sample green-space marker in the Medini area.' },
    { id: 'bukit-indah-recreation-park', name: 'Bukit Indah Recreation Park', category: 'parks', lat: 1.4798, lng: 103.6593, area: 'Bukit Indah', description: 'Sample recreation marker for the Bukit Indah neighbourhood.' },
    { id: 'forest-city-waterfront-park', name: 'Forest City Waterfront Park', category: 'parks', lat: 1.3530, lng: 103.5850, area: 'Forest City', description: 'Illustrative waterfront and open-space marker in the southern part of the city.' },

    { id: 'mbip-medini-office', name: 'MBIP Medini Office', category: 'public-facilities', lat: 1.4262, lng: 103.6364, area: 'Bandar Medini Iskandar', description: 'Public-service facility marker near the MBIP office in Medini.' },
    { id: 'educity-sports-complex', name: 'EduCity Sports Complex', category: 'public-facilities', lat: 1.4255, lng: 103.6384, area: 'EduCity', description: 'Illustrative public sports-facility marker in the EduCity area.' },
    { id: 'medini-health-facility', name: 'Medini Health Facility', category: 'public-facilities', lat: 1.4218, lng: 103.6295, area: 'Medini', description: 'Sample health-service location for demonstrating facility mapping.' },
    { id: 'puteriharbour-ferry-terminal', name: 'Puteri Harbour Ferry Terminal', category: 'public-facilities', lat: 1.4147, lng: 103.6562, area: 'Puteri Harbour', description: 'Passenger terminal location shown as a public transport facility.' },
    { id: 'gelang-patah-service-centre', name: 'Gelang Patah Service Centre', category: 'public-facilities', lat: 1.4490, lng: 103.5770, area: 'Gelang Patah', description: 'Illustrative civic-service facility marker for the Gelang Patah area.' },

    { id: 'legoland-malaysia', name: 'LEGOLAND Malaysia Resort', category: 'tourism', lat: 1.4270, lng: 103.6290, area: 'Medini', description: 'Tourism attraction marker in Iskandar Puteri.' },
    { id: 'puteri-harbour-marina', name: 'Puteri Harbour Marina', category: 'tourism', lat: 1.4180, lng: 103.6567, area: 'Puteri Harbour', description: 'Marina and waterfront attraction marker.' },
    { id: 'kota-iskandar-plaza', name: 'Kota Iskandar', category: 'tourism', lat: 1.4660, lng: 103.6120, area: 'Kota Iskandar', description: 'Civic and architectural destination marker in the state administrative precinct.' },
    { id: 'sunway-big-box', name: 'Sunway Big Box Retail Park', category: 'tourism', lat: 1.4198, lng: 103.6225, area: 'Medini', description: 'Retail and visitor destination marker in the Medini area.' },
    { id: 'forest-city-tourism', name: 'Forest City Visitor Area', category: 'tourism', lat: 1.3480, lng: 103.5860, area: 'Forest City', description: 'Illustrative visitor-area marker in the south of Iskandar Puteri.' },

    { id: 'nusa-idaman-community', name: 'Nusa Idaman Community Point', category: 'community', lat: 1.4810, lng: 103.6320, area: 'Nusa Idaman', description: 'Sample community access point for demonstrating local service mapping.' },
    { id: 'bukit-indah-community', name: 'Bukit Indah Community Point', category: 'community', lat: 1.4810, lng: 103.6600, area: 'Bukit Indah', description: 'Sample community facility marker for the Bukit Indah neighbourhood.' },
    { id: 'gelang-patah-community', name: 'Gelang Patah Community Point', category: 'community', lat: 1.4490, lng: 103.5720, area: 'Gelang Patah', description: 'Sample local community marker for the Gelang Patah area.' },
    { id: 'medini-community', name: 'Medini Community Point', category: 'community', lat: 1.4310, lng: 103.6320, area: 'Medini', description: 'Sample community service marker in central Iskandar Puteri.' }
  ]
};
