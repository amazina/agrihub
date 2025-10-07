# AgriHub - Agricultural Marketplace Platform

AgriHub is a comprehensive web application designed for the Rwandan agricultural sector. It connects farmers with buyers, provides market information, and offers financial services to support the growth of the agricultural economy.

## Features

### For Farmers
- **Marketplace**: Connect directly with buyers across Rwanda
- **Market Information**: Access real-time prices and demand forecasts
- **Weather Insights**: Receive accurate weather forecasts tailored to your location
- **Financial Services**: Access loans, insurance, and savings products
- **Training & Support**: Access best practices and expert advice

### For Buyers
- **Direct Sourcing**: Connect with verified farmers across different regions
- **Quality Assurance**: Source high-quality products with detailed information
- **Competitive Prices**: Eliminate middlemen and get the best prices
- **Reliable Supply**: Access consistent supply throughout the year
- **Transparent Transactions**: Secure payment system with detailed invoices

### Market Information
- **Real-time Prices**: Current market prices for agricultural commodities
- **Price Trends**: Historical price data and trend analysis
- **Weather Forecasts**: Agricultural weather information and advisories
- **Premium Insights**: Advanced analytics for premium users

### Financial Services
- **Loans**: Input loans, equipment loans, and working capital loans
- **Insurance**: Crop, livestock, and equipment insurance
- **Savings**: Agricultural savings products
- **Payment Solutions**: Secure payment processing

## Technology Stack

- **Backend**: PHP with Laravel Framework
- **Frontend**: HTML5, CSS3, JavaScript, Tailwind CSS
- **Database**: SQLite (development), MySQL (production)
- **API**: RESTful API for mobile and external integrations

## Installation

1. Clone the repository:
   ```
   git clone https://github.com/yourusername/agrihub.git
   ```

2. Install dependencies:
   ```
   composer install
   ```

3. Create and configure the database:
   ```
   touch database/database.sqlite
   ```

4. Run migrations:
   ```
   php artisan migrate
   ```

5. Seed the database (optional):
   ```
   php artisan db:seed
   ```

6. Start the development server:
   ```
   php artisan serve
   ```

## Usage

1. Visit `http://localhost:8000` to access the main website
2. Register as a farmer or buyer
3. Explore the marketplace, market information, and financial services

## API Endpoints

- `GET /api/farmers` - Get all farmers
- `GET /api/farmers/{id}` - Get a specific farmer

## Contributing

1. Fork the repository
2. Create a feature branch
3. Commit your changes
4. Push to the branch
5. Create a pull request

## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## Contact

For support or inquiries, please contact us at info@agrihub.rw