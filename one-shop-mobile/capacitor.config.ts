import type { CapacitorConfig } from '@capacitor/cli';

const config: CapacitorConfig = {
  appId: 'al.myone.shop',
  appName: 'ONE Shop',
  webDir: 'dist',
  server: {
    // Use http scheme so the WebView doesn't block HTTP API calls
    // (https scheme causes mixed-content blocking against http://LAN_IP)
    androidScheme: 'http',
    cleartext: true,
  },
};

export default config;
